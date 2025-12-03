<?php 
error_reporting(0);
session_start();
$actualsesion = $_SESSION['nombre'];

if($actualsesion == null || $actualsesion == '' /*|| $actualsesion != 'Administrador'*/){
    header("Location: ../includes/_sesion/login.php");
    //header("Location: ../includes/_sesion/cerrarSesion.php");
	die();

}
else
{
	header("Location: usuarios.php");
}

/*
echo "<script language='JavaScript'>
alert('Necesitamos validar que eres Administrador para acceder a esta vista!!Vuelve a Iniciar Sesion(".$actualsesion.")');
location.assign('../includes/_sesion/cerrarSesion.php');
</script>"*/

?>