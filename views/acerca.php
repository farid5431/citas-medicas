<?php
// Seguridad de sesiones
session_start();
error_reporting(0);
$varsesion = $_SESSION['nombre'];

if ($varsesion == null || $varsesion = '') {
    header("Location: ../includes/_sesion/login.php");
    die();
}
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="Información del sistema">
    <meta name="author" content="Farid Andrade Marcos">
    <title>Información - Dental Carisma</title>
    <script src="../js/jquery.min.js"></script>
</head>

<?php include "../includes/header.php"; ?>

<body id="page-top">

    <style>
        .card-modern {
            border: none;
            border-radius: 15px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.05);
            background: #fff;
            overflow: hidden;
            transition: transform 0.2s;
        }

        .bg-gradient-primary-custom {
            background: linear-gradient(45deg, #4e73df 0%, #224abe 100%);
            color: white;
        }

        .profile-card {
            text-align: center;
        }

        .profile-icon {
            font-size: 3rem;
            color: #4e73df;
            margin-bottom: 1rem;
            background: #f8f9fc;
            width: 80px;
            height: 80px;
            line-height: 80px;
            border-radius: 50%;
            display: inline-block;
        }

        .service-list-item {
            background-color: #f8f9fc;
            border-radius: 10px;
            padding: 15px;
            margin-bottom: 10px;
            border-left: 4px solid #4e73df;
        }

        .social-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 40px;
            height: 40px;
            border-radius: 50%;
            color: white;
            transition: opacity 0.3s;
            text-decoration: none !important;
        }

        .social-btn:hover {
            opacity: 0.8;
            color: white;
        }

        .btn-fb {
            background-color: #3b5998;
        }

        .btn-ins {
            background-color: #E1306C;
        }
    </style>

    <div class="container-fluid">

        <div class="d-sm-flex align-items-center justify-content-between mb-4 mt-2">
            <h1 class="h3 mb-0 text-gray-800">Información Institucional</h1>
        </div>

        <div class="row">

            <div class="col-lg-8 mb-4">
                <div class="card card-modern h-100">
                    <div class="card-header py-3 bg-gradient-primary-custom">
                        <h6 class="m-0 font-weight-bold"><i class="fas fa-hospital-alt mr-2"></i>Consultorio Dental
                            CARISMA</h6>
                    </div>
                    <div class="card-body">
                        <div class="text-center mb-4">
                            <i class="fas fa-tooth fa-3x text-gray-300 mb-3"></i>
                            <h4 class="font-weight-bold text-gray-800">Pasión por tu sonrisa</h4>
                        </div>

                        <p class="lead text-gray-700">
                            Brindamos tratamiento de ortodoncia y procedimientos dentales integrales. Estamos aquí para
                            escuchar tus necesidades y diseñar un plan de tratamiento 100% personalizado.
                        </p>

                        <hr>

                        <h5 class="font-weight-bold text-primary mb-3">Servicios de Vanguardia</h5>
                        <p class="mb-4">Utilizamos las últimas tecnologías y técnicas dentales para garantizar el
                            tratamiento más avanzado:</p>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="service-list-item">
                                    <i class="fas fa-magic text-primary mr-2"></i> Blanqueamiento Dental
                                </div>
                                <div class="service-list-item">
                                    <i class="fas fa-smile text-primary mr-2"></i> Carillas Estéticas
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="service-list-item">
                                    <i class="fas fa-screw text-primary mr-2"></i> Implantes Dentales
                                </div>
                                <div class="service-list-item">
                                    <i class="fas fa-notes-medical text-primary mr-2"></i> Periodoncia
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-4 mb-4">
                <div class="card card-modern h-100">
                    <div class="card-header py-3 bg-white border-bottom-0">
                        <h6 class="m-0 font-weight-bold text-gray-800">Créditos del Sistema</h6>
                    </div>
                    <div class="card-body profile-card">
                        <div class="profile-icon">
                            <i class="fas fa-code"></i>
                        </div>
                        <h5 class="font-weight-bold text-gray-800">Farid Andrade Marcos</h5>
                        <p class="text-muted small">Desarrollador Full Stack</p>

                        <p class="mt-3 text-gray-600 font-italic small">
                            "Sistema creado exclusivamente para el consultorio Dental Carisma."
                        </p>

                        <hr class="my-4">

                        <p class="mb-2 font-weight-bold text-gray-700">¿Deseas contactarme?</p>
                        <div class="d-flex justify-content-center gap-2">
                            <a href="https://www.facebook.com/leons.prosazo/" target="_blank"
                                class="social-btn btn-fb mr-2" title="Facebook">
                                <i class="fab fa-facebook-f"></i>
                            </a>
                            <a href="https://www.instagram.com/tagoto4312_2/" target="_blank" class="social-btn btn-ins"
                                title="Instagram">
                                <i class="fab fa-instagram"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>

        </div>

    </div>
</body>
<?php include "../includes/footer.php"; ?>

</html>