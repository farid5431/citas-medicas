const inputs = document.querySelectorAll(".input");

// --- Función para AÑADIR la clase 'focus' ---
// (Cambié el nombre de 'addcl' a 'addFocus' para que sea más claro)
function addFocus() {
    let parent = this.parentNode.parentNode;
    parent.classList.add("focus");
}

// --- Función para QUITAR la clase 'focus' ---
// (Cambié el nombre de 'remcl' a 'removeFocus')
function removeFocus() {
    let parent = this.parentNode.parentNode;
    if (this.value == "") {
        parent.classList.remove("focus");
    }
}

// --- Recorremos cada input ---
inputs.forEach(input => {
    
    // <<< ¡ESTA ES LA MEJORA! >>>
    // Comprueba el estado al cargar la página.
    // Si el input ya tiene un valor (por autocompletado),
    // le decimos que active la animación 'focus' de inmediato.
    if (input.value !== "") {
        input.parentNode.parentNode.classList.add("focus");
    }

    // Asignamos los eventos de 'focus' (al hacer clic)
    input.addEventListener("focus", addFocus);

    // Asignamos los eventos de 'blur' (al salir del clic)
    input.addEventListener("blur", removeFocus);
});