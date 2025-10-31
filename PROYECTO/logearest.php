<?php
    include("conexion.php");
    $user = $_POST["documento"];
    $pass = $_POST["contrasena"];

    $admin = mysqli_query($conexion, 
        "SELECT * FROM estudiantes WHERE documento='$user' AND contrasena='$pass'"
    ) or die("Problemas en el select: " . mysqli_error($conexion));

    if (mysqli_num_rows($admin) > 0) {
        $row = mysqli_fetch_array($admin);
        $nombre = $row[2];
        $apellidos = $row[3];

        session_start();
        $_SESSION["nombre"] = $nombre;
        $_SESSION["apellidos"] = $apellidos;
        $_SESSION["tipo_usuario"] = "estudiante";
        $_SESSION["documento"] = $user;
        $_SESSION["cedula_estudiante"] = $user;

        header("Location: adminest.php");
        exit();
    } else {
        
        header("Location: loginest.php?error=1");
        exit();
    }
?>