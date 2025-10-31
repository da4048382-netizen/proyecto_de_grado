<?php
    include("conexion.php");
    $user = $_POST["cedula"];
    $pass = $_POST["contrasena"];

    $admin = mysqli_query($conexion, 
        "SELECT * FROM acudientes WHERE cedula='$user' AND contrasena='$pass'"
    ) or die("Problemas en el select: " . mysqli_error($conexion));

    if (mysqli_num_rows($admin) > 0) {
        $row = mysqli_fetch_array($admin);
        $nombre = $row[2];
        $apellidos = $row[3];

        session_start();
        $_SESSION["nombre"] = $nombre;
        $_SESSION["apellidos"] = $apellidos;

        header("Location:adminacudientes.php");
        exit();
    } else {
        
        header("Location: loginacudiente.php?error=1");
        exit();
    }
?>
