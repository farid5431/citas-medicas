<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Iniciar Sesión | Consultorio Carisma</title>
    
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">

    <link rel="stylesheet" href="../../css/style.css">

</head>
<body class="login-body"> <div class="logo-container">
        Consultorio Carisma
    </div>

    <div class="login-card">
        <h1>Iniciar sesión</h1>
        <p class="subtitle">Accede con tu usuario y contraseña</p>

        <form class="login-form" action="../../controlador/controlador.php" method="POST">
            
            <div class="input-group">
                <label for="usuario">Usuario</label>
                <div class="input-wrapper">
                    <i class="fa-solid fa-user"></i>
                    <input type="text" id="usuario" name="nombre" placeholder="Escribe tu usuario" required>
                </div>
            </div>

            <div class="input-group">
                <label for="password">Contraseña</label>
                <div class="input-wrapper">
                    <i class="fa-solid fa-lock"></i>
                    <input type="password" id="password" name="password" placeholder="••••••••" required>
                    <i class="fa-solid fa-eye" id="togglePassword"></i>
                </div>
            </div>

            <input type="hidden" name="accion" value="acceso_user">

            <button type="submit" class="btn-submit">
                Entrar
                <i class="fa-solid fa-arrow-right"></i>
            </button>
        </form>

        <p class="legal-text">
            
        </p>
    </div>

    <p class="footer-text">
        Sistema desarrollado por Farid Andrade Marcos
    </p>

    <script>
        const togglePassword = document.getElementById('togglePassword');
        const passwordInput = document.getElementById('password');

        togglePassword.addEventListener('click', function () {
            // Cambia el tipo de input (de password a text)
            const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
            passwordInput.setAttribute('type', type);
            
            // Cambia el ícono (de ojo a ojo-tachado)
            this.classList.toggle('fa-eye');
            this.classList.toggle('fa-eye-slash');
        });
    </script>

</body>
</html>