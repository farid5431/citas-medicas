<?php
require_once("../modelo/modelos.php");

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['accion'])) {
    switch ($_POST['accion']) {

        // LOGIN
        case 'acceso_user':
            acceso_user();
            break;

        // INSERTS
        case 'insert_doctor':
            insert_doctor();
            break;

        case 'insert_cita':
            insert_cita();
            break;

        case 'insert_esp':
            insert_esp();
            break;

        case 'insert_horario':
            insert_horario();
            break;

        case 'insert_paciente':
            insert_paciente();
            break;

        case 'insertar_antecedente':
            insertar_antecedente();
            break;

        // EDITS
        case 'editar_user':
            editar_user();
            break;

        case 'editar_paciente':
            editar_paciente();
            break;

        case 'editar_esp':
            editar_esp();
            break;

        case 'editar_doctor':
            editar_doctor();
            break;

        case 'editar_hora':
            editar_hora();
            break;

        case 'editar_cita':
            editar_cita();
            break;

        default:
            // opcional: manejar acción inválida
            // echo "Acción no reconocida";
            break;
    }
}
