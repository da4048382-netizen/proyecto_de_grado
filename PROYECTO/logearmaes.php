<?php
    include("conexion.php");
    $user = $_POST["cedula"];
    $pass = $_POST["contrasena"];

    $admin = mysqli_query($conexion, 
        "SELECT * FROM maestros WHERE cedula='$user' AND contrasena='$pass'"
    ) or die("Problemas en el select: " . mysqli_error($conexion));

    if (mysqli_num_rows($admin) > 0) {
        $row = mysqli_fetch_array($admin);
        $nombre = $row[2];
        $apellidos = $row[3];
        $cedula = $row[1];

        session_start();
        $_SESSION["nombre"] = $nombre;
        $_SESSION["apellidos"] = $apellidos;
        $_SESSION["cedula"] = $cedula;
        $_SESSION["cedula_maestro"] = $cedula;
        $_SESSION["tipo_usuario"] = "maestro";

        header("Location: adminmaes.php");
        exit();
    } else {
        
        header("Location: loginmaes.php?error=1");
        exit();
    }
?>


