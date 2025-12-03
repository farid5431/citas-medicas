<?php
// Seguridad
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
error_reporting(0);

$varsesion = $_SESSION['nombre'] ?? null;
if ($varsesion == null || $varsesion == '') {
    header("Location: _sesion/login.php");
    die();
}

// Conexión BD (una sola vez)
require_once("../db.php");

// Obtener citas existentes para marcar horarios ocupados en el calendario
$sql_citas = "SELECT 
                c.fecha,
                c.hora,
                p.nombre              AS nombre,
                d.nombres             AS nombres,
                e.nombre              AS especialidad,
                c.observacion,
                c.estado
              FROM citas c
              INNER JOIN doctor         d ON d.id = c.id_doctor
              INNER JOIN pacientes      p ON p.id = c.id_paciente
              INNER JOIN especialidades e ON e.id = c.id_especialidad";

$resultado_citas = mysqli_query($conexion, $sql_citas);

$citas_existentes = [];

while ($cita = mysqli_fetch_assoc($resultado_citas)) {
    $citas_existentes[] = [
        'fecha'        => $cita['fecha'],
        'hora'         => $cita['hora'],
        'nombre'       => $cita['nombre'],
        'nombres'      => $cita['nombres'],
        'especialidad' => $cita['especialidad'],
        'observacion'  => $cita['observacion'],
        'estado'       => $cita['estado'], // normalmente id de tabla estado
    ];
}

// Convertir a JSON para usar en JS
$citas_json = json_encode($citas_existentes);
?>

<div class="modal fade" id="citas" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header bg-dark text-white">
                <h3 class="modal-title" id="exampleModalLabel">Agregar nueva cita</h3>
                <button type="button" class="btn btn-black" data-dismiss="modal">
                    <i class="fa fa-times" aria-hidden="true"></i>
                </button>
            </div>

            <div class="modal-body">
                <!-- IMPORTANTE: apunta al controlador -->
                <form action="../controlador/controlador.php" method="POST" id="form-cita">

                    <!-- ================= CALENDARIO ================= -->
                    <div class="calendar-container mb-4">
                        <div class="calendar-header mb-3">
                            <button type="button" id="prev-month" class="btn btn-outline-primary btn-sm">
                                <i class="fas fa-chevron-left"></i>
                            </button>
                            <h5 id="current-month" class="mb-0 mx-3">Mes Año</h5>
                            <button type="button" id="next-month" class="btn btn-outline-primary btn-sm">
                                <i class="fas fa-chevron-right"></i>
                            </button>
                        </div>

                        <div class="calendar-grid mb-3">
                            <div class="calendar-day-header">Dom</div>
                            <div class="calendar-day-header">Lun</div>
                            <div class="calendar-day-header">Mar</div>
                            <div class="calendar-day-header">Mié</div>
                            <div class="calendar-day-header">Jue</div>
                            <div class="calendar-day-header">Vie</div>
                            <div class="calendar-day-header">Sáb</div>
                            <!-- Días dinámicos por JS -->
                        </div>

                        <div class="time-slots-container mb-3">
                            <h6>Horarios disponibles para <span id="selected-date">Selecciona una fecha</span></h6>
                            <div class="time-slots" id="time-slots">
                                <p class="text-muted">Selecciona una fecha para ver los horarios disponibles</p>
                            </div>
                        </div>

                        <div class="selected-info alert alert-info py-2" id="selected-info" style="display: none;">
                            <small><strong>Seleccionado:</strong> <span id="selected-datetime"></span></small>
                        </div>

                        <div class="legend">
                            <div class="legend-item">
                                <div class="legend-color attended"></div>
                                <small>Cita Atendida</small>
                            </div>
                            <div class="legend-item">
                                <div class="legend-color pending"></div>
                                <small>Cita Pendiente</small>
                            </div>
                            <div class="legend-item">
                                <div class="legend-color unavailable"></div>
                                <small>No Disponible</small>
                            </div>
                        </div>
                    </div>

                    <!-- Campos ocultos para fecha y hora seleccionadas -->
                    <input type="hidden" id="fecha" name="fecha" required>
                    <input type="hidden" id="hora" name="hora" required>

                    <!-- ================= CAMPOS DEL FORM ================= -->

                    <!-- Paciente -->
                    <div class="form-group">
                        <label>Paciente</label>
                        <select class="form-control" id="id_paciente" name="id_paciente" required>
                            <option value="">--Selecciona una opción--</option>
                            <?php
                            $sql_pac = "SELECT id, nombre FROM pacientes ORDER BY nombre ASC";
                            $res_pac = mysqli_query($conexion, $sql_pac);
                            while ($p = mysqli_fetch_assoc($res_pac)) {
                                echo '<option value="' . $p['id'] . '">' . htmlspecialchars($p['nombre']) . '</option>';
                            }
                            ?>
                        </select>
                    </div>

                    <!-- Doctor -->
                    <div class="form-group">
                        <label>Doctor</label>
                        <select class="form-control" id="id_doctor" name="id_doctor" required>
                            <option value="">--Selecciona una opción--</option>
                            <?php
                            $sql_doc = "SELECT id, nombres FROM doctor ORDER BY nombres ASC";
                            $res_doc = mysqli_query($conexion, $sql_doc);
                            while ($d = mysqli_fetch_assoc($res_doc)) {
                                echo '<option value="' . $d['id'] . '">' . htmlspecialchars($d['nombres']) . '</option>';
                            }
                            ?>
                        </select>
                    </div>

                    <!-- Tipo de atención (Especialidad) -->
                    <div class="form-group">
                        <label>Tipo de Atención</label>
                        <select class="form-control" id="id_especialidad" name="id_especialidad" required>
                            <option value="">--Selecciona una opción--</option>
                            <?php
                            $sql_esp = "SELECT id, nombre, precio FROM especialidades ORDER BY nombre ASC";
                            $res_esp = mysqli_query($conexion, $sql_esp);
                            while ($e = mysqli_fetch_assoc($res_esp)) {
                                // Incluimos el precio en el texto para que el usuario lo vea
                                $label = $e['nombre'] . ' - S/ ' . number_format((float)$e['precio'], 2);
                                echo '<option value="' . $e['id'] . '">' . htmlspecialchars($label) . '</option>';
                            }
                            ?>
                        </select>
                    </div>

                    <!-- Observación -->
                    <div class="form-group">
                        <label for="observacion">Observación:</label>
                        <input class="form-control"
                               name="observacion"
                               id="observacion"
                               type="text"
                               placeholder="Escribe una observación del paciente"
                               required>
                    </div>

                    <!-- Estado -->
                    <div class="form-group">
                        <label for="estado" class="form-label">Estado:</label>
                        <select name="estado" id="estado" class="form-control" required>
                            <option value="">--Selecciona una opción--</option>
                            <!-- Asumiendo que 1 = Atendido, 2 = Pendiente en tu tabla estado -->
                            <option value="1">Atendido</option>
                            <option value="2">Pendiente</option>
                        </select>
                    </div>

                    <!-- Acción para el controlador -->
                    <input type="hidden" name="accion" value="insert_cita">

                    <!-- Botones -->
                    <div class="mb-3">
                        <button type="submit"
                                id="register"
                                class="btn btn-success"
                                name="registrar"
                                disabled>
                            Guardar
                        </button>
                        <a href="citas.php" class="btn btn-danger">Cancelar</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<style>
.calendar-container {
    border-radius: 16px;
    padding: 18px 18px 12px;
    background: #ffffff;
    box-shadow: 0 8px 24px rgba(15, 23, 42, 0.06);
    border: 1px solid rgba(148, 163, 253, 0.15);
}

/* Header con mes y flechas */
.calendar-header {
    display: flex;
    justify-content: center;
    align-items: center;
    gap: 14px;
    margin-bottom: 10px;
}

.calendar-header button {
    border: none;
    width: 30px;
    height: 30px;
    border-radius: 999px;
    display: flex;
    align-items: center;
    justify-content: center;
    background: #eef2ff;
    color: #4f46e5;
    cursor: pointer;
    transition: all 0.2s ease;
    padding: 0;
}

.calendar-header button:hover {
    background: #4f46e5;
    color: #ffffff;
    box-shadow: 0 4px 10px rgba(79, 70, 229, 0.25);
}

#current-month {
    font-weight: 700;
    font-size: 1rem;
    color: #111827;
}

/* Grid del calendario */
.calendar-grid {
    display: grid;
    grid-template-columns: repeat(7, 1fr);
    gap: 4px;
    margin-bottom: 10px;
}

/* Encabezado días de la semana */
.calendar-day-header {
    text-align: center;
    font-weight: 600;
    padding: 6px 0;
    background: #f3f4ff;
    color: #4b5563;
    font-size: 0.78rem;
    text-transform: uppercase;
    letter-spacing: 0.04em;
    border-radius: 10px;
}

/* Celdas de días */
.calendar-day {
    height: 68px;
    border-radius: 10px;
    padding: 6px 6px 4px;
    background-color: #ffffff;
    border: 1px solid #e5e7eb;
    cursor: pointer;
    font-size: 0.8rem;
    overflow: hidden;
    position: relative;
    display: flex;
    flex-direction: column;
    gap: 2px;
    transition: all 0.18s ease;
    color: #111827;
}

.calendar-day:hover {
    transform: translateY(-1px);
    box-shadow: 0 4px 10px rgba(15, 23, 42, 0.08);
    border-color: #93c5fd;
}

/* Día seleccionado */
.calendar-day.selected {
    background: linear-gradient(180deg, #eff6ff, #dbeafe);
    border-color: #3b82f6;
    box-shadow: 0 4px 14px rgba(37, 99, 235, 0.18);
}

/* Días con citas */
.calendar-day.has-appointments {
    border-color: #fb923c;
    background: #fff7ed;
}

/* Días de otros meses (desactivados visualmente) */
.calendar-day.other-month {
    color: #9ca3af;
    background-color: #f9fafb;
    border-style: dashed;
    cursor: default;
    box-shadow: none;
}

.calendar-day.other-month:hover {
    transform: none;
    box-shadow: none;
    border-color: #e5e7eb;
}

/* ===================== Time slots ===================== */

.time-slots-container {
    margin-top: 6px;
    border-radius: 14px;
    padding: 10px 10px 8px;
    background-color: #ffffff;
    border: 1px solid #e5e7eb;
    box-shadow: 0 6px 18px rgba(148, 163, 253, 0.08);
}

.time-slots-container h6 {
    font-size: 0.85rem;
    font-weight: 600;
    color: #111827;
    margin: 0 0 6px;
}

.time-slots {
    display: flex;
    flex-wrap: wrap;
    gap: 6px;
    max-height: 130px;
    overflow-y: auto;
    padding: 2px;
}

/* Cada horario */
.time-slot {
    padding: 6px 10px;
    border-radius: 999px;
    border: 1px solid #d1d5db;
    background-color: #f9fafb;
    font-size: 0.78rem;
    cursor: pointer;
    flex: 0 0 calc(25% - 6px);
    text-align: center;
    white-space: nowrap;
    transition: all 0.18s ease;
    color: #111827;
}

.time-slot:hover {
    background-color: #e5f2ff;
    border-color: #60a5fa;
    box-shadow: 0 2px 6px rgba(37, 99, 235, 0.18);
}

/* Slot seleccionado */
.time-slot.selected {
    background-color: #22c55e;
    border-color: #16a34a;
    color: #ffffff;
    font-weight: 600;
    box-shadow: 0 3px 10px rgba(34, 197, 94, 0.4);
}

/* Slot ocupado */
.time-slot.unavailable {
    background-color: #fee2e2;
    border-color: #fecaca;
    color: #991b1b;
    cursor: not-allowed;
    text-decoration: line-through;
    box-shadow: none;
}

/* ===================== Selección resumen ===================== */

.selected-info {
    margin-top: 6px;
    padding: 6px 10px;
    font-size: 0.78rem;
    border-radius: 10px;
    background: #eff6ff;
    color: #1d4ed8;
    display: flex;
    align-items: center;
    gap: 4px;
}

/* ===================== Leyenda ===================== */

.legend {
    display: flex;
    gap: 12px;
    justify-content: center;
    flex-wrap: wrap;
    margin-top: 8px;
    font-size: 0.72rem;
    color: #6b7280;
}

.legend-item {
    display: flex;
    align-items: center;
    gap: 6px;
}

.legend-color {
    width: 12px;
    height: 12px;
    border-radius: 4px;
}

/* Cita atendida */
.legend-color.attended {
    background-color: #bbf7d0;
    border: 1px solid #22c55e;
}

/* Pendiente */
.legend-color.pending {
    background-color: #fef9c3;
    border: 1px solid #facc15;
}

/* No disponible */
.legend-color.unavailable {
    background-color: #fee2e2;
    border: 1px solid #f97316;
}

/* ===================== Dots / contador ===================== */

.appointment-dot {
    display: inline-block;
    width: 7px;
    height: 7px;
    border-radius: 50%;
    margin-right: 2px;
    margin-top: 1px;
}

.appointment-dot.attended { background-color: #22c55e; }
.appointment-dot.pending { background-color: #facc15; }

.appointment-count {
    position: absolute;
    bottom: 4px;
    right: 4px;
    background: rgba(15,23,42,0.85);
    color: #f9fafb;
    border-radius: 999px;
    width: 18px;
    height: 18px;
    font-size: 0.6rem;
    display: flex;
    align-items: center;
    justify-content: center;
}

/* ===================== Responsive ===================== */

@media (max-width: 576px) {
    .calendar-container {
        padding: 12px;
    }
    .calendar-day {
        height: 56px;
        font-size: 0.72rem;
    }
    .time-slot {
        flex: 0 0 calc(33.33% - 6px);
        font-size: 0.72rem;
    }
}
</style>

<script>
// =================== JS Calendario y validaciones ===================

// Datos desde PHP
const existingAppointments = <?php echo $citas_json; ?>;

let currentDate = new Date();
let selectedDate = null;
let selectedTime = null;

document.addEventListener('DOMContentLoaded', function () {
    generateCalendar(currentDate);

    document.getElementById('prev-month').addEventListener('click', prevMonth);
    document.getElementById('next-month').addEventListener('click', nextMonth);
    document.getElementById('form-cita').addEventListener('submit', validateForm);
});

function generateCalendar(date) {
    const calendarGrid = document.querySelector('.calendar-grid');

    // Limpiar días (dejar headers)
    while (calendarGrid.children.length > 7) {
        calendarGrid.removeChild(calendarGrid.lastChild);
    }

    const monthNames = [
        "Enero","Febrero","Marzo","Abril","Mayo","Junio",
        "Julio","Agosto","Septiembre","Octubre","Noviembre","Diciembre"
    ];
    document.getElementById('current-month').textContent =
        `${monthNames[date.getMonth()]} ${date.getFullYear()}`;

    const firstDay = new Date(date.getFullYear(), date.getMonth(), 1);
    const lastDay  = new Date(date.getFullYear(), date.getMonth() + 1, 0);
    const firstDayOfWeek = firstDay.getDay();
    const prevMonthLastDay = new Date(date.getFullYear(), date.getMonth(), 0).getDate();

    // Días del mes anterior
    for (let i = firstDayOfWeek - 1; i >= 0; i--) {
        const dayElement = createDayElement(prevMonthLastDay - i, true);
        calendarGrid.appendChild(dayElement);
    }

    // Días del mes actual
    for (let i = 1; i <= lastDay.getDate(); i++) {
        const dayDate = new Date(date.getFullYear(), date.getMonth(), i);
        const dayElement = createDayElement(i, false, dayDate);
        calendarGrid.appendChild(dayElement);
    }

    // Relleno siguiente mes (6 filas = 42 celdas)
    const totalCells = 42;
    const daysSoFar = firstDayOfWeek + lastDay.getDate();
    const nextMonthDays = totalCells - daysSoFar;

    for (let i = 1; i <= nextMonthDays; i++) {
        const dayElement = createDayElement(i, true);
        calendarGrid.appendChild(dayElement);
    }
}

function createDayElement(dayNumber, isOtherMonth, date = null) {
    const dayElement = document.createElement('div');
    dayElement.className = 'calendar-day';
    dayElement.textContent = dayNumber;

    if (isOtherMonth) {
        dayElement.classList.add('other-month');
        return dayElement;
    }

    const dateString = formatDate(date);
    const dayAppointments = existingAppointments.filter(apt => apt.fecha === dateString);

    if (dayAppointments.length > 0) {
        dayElement.classList.add('has-appointments');

        dayAppointments.forEach(apt => {
            const dot = document.createElement('span');
            dot.className = 'appointment-dot ' + (apt.estado == 1 ? 'attended' : 'pending');
            const time = apt.hora.substring(0,5);
            dot.title = `${time} - ${apt.nombre} (${apt.especialidad})`;
            dayElement.appendChild(dot);
        });

        const countBadge = document.createElement('div');
        countBadge.className = 'appointment-count';
        countBadge.textContent = dayAppointments.length;
        countBadge.title = `${dayAppointments.length} cita(s) programada(s)`;
        dayElement.appendChild(countBadge);
    }

    if (selectedDate && formatDate(selectedDate) === dateString) {
        dayElement.classList.add('selected');
    }

    dayElement.addEventListener('click', () => selectDate(date));

    return dayElement;
}

function formatDate(date) {
    const y = date.getFullYear();
    const m = String(date.getMonth() + 1).padStart(2,'0');
    const d = String(date.getDate()).padStart(2,'0');
    return `${y}-${m}-${d}`;
}

function selectDate(date) {
    selectedDate = date;
    selectedTime = null;
    updateSelectedDateDisplay();
    generateTimeSlots();
    generateCalendar(currentDate);
    updateSubmitButton();
}

function updateSelectedDateDisplay() {
    const info = document.getElementById('selected-info');

    if (selectedDate) {
        const dateString = formatDate(selectedDate);
        const formattedDate = selectedDate.toLocaleDateString('es-ES', {
            weekday: 'long', year: 'numeric', month: 'long', day: 'numeric'
        });

        document.getElementById('selected-date').textContent = formattedDate;
        document.getElementById('fecha').value = dateString;

        if (selectedTime) {
            document.getElementById('selected-datetime').textContent =
                `${formattedDate} a las ${selectedTime}`;
            info.style.display = 'block';
        } else {
            info.style.display = 'none';
        }
    } else {
        document.getElementById('selected-date').textContent = 'Selecciona una fecha';
        document.getElementById('fecha').value = '';
        info.style.display = 'none';
    }

    document.getElementById('hora').value = selectedTime || '';
}

function generateTimeSlots() {
    const container = document.getElementById('time-slots');
    container.innerHTML = '';

    if (!selectedDate) {
        container.innerHTML = '<p class="text-muted">Selecciona una fecha para ver los horarios disponibles</p>';
        return;
    }

    const dateString = formatDate(selectedDate);
    const dateAppointments = existingAppointments.filter(apt => apt.fecha === dateString);

    for (let hour = 8; hour <= 20; hour++) {
        for (let minute = 0; minute < 60; minute += 30) {
            const timeString = `${String(hour).padStart(2,'0')}:${String(minute).padStart(2,'0')}`;
            const fullTimeString = `${timeString}:00`;

            const existingAppointment = dateAppointments.find(apt => apt.hora === fullTimeString);
            const isOccupied = !!existingAppointment;

            const slot = document.createElement('div');
            slot.className = 'time-slot ' + (isOccupied ? 'unavailable' : '') +
                             (selectedTime === timeString ? ' selected' : '');
            slot.textContent = timeString;

            if (isOccupied) {
                slot.title = `Ocupado: ${existingAppointment.nombre} - ${existingAppointment.especialidad}`;
            } else {
                slot.title = `Horario disponible: ${timeString}`;
                slot.addEventListener('click', () => selectTime(timeString));
            }

            container.appendChild(slot);
        }
    }
}

function selectTime(time) {
    selectedTime = time;
    updateSelectedDateDisplay();
    generateTimeSlots();
    updateSubmitButton();
}

function prevMonth() {
    currentDate.setMonth(currentDate.getMonth() - 1);
    generateCalendar(currentDate);
}

function nextMonth() {
    currentDate.setMonth(currentDate.getMonth() + 1);
    generateCalendar(currentDate);
}

function updateSubmitButton() {
    const btn = document.getElementById('register');
    btn.disabled = !(selectedDate && selectedTime);
}

function validateForm(e) {
    if (!selectedDate || !selectedTime) {
        e.preventDefault();
        alert('Por favor, selecciona una fecha y hora para la cita.');
        return false;
    }

    const dateString = formatDate(selectedDate);
    const fullTimeString = `${selectedTime}:00`;

    const isOccupied = existingAppointments.some(apt =>
        apt.fecha === dateString && apt.hora === fullTimeString
    );

    if (isOccupied) {
        e.preventDefault();
        alert('Este horario ya está ocupado. Por favor, selecciona otro.');
        return false;
    }

    return true;
}
</script>
