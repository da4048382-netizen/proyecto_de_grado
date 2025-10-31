<?php
    include("conexion.php");
    $user = $_POST["cedula"];
    $pass = $_POST["contrasena"];

    $admin = mysqli_query($conexion, 
        "SELECT * FROM coordinadora WHERE cedula='$user' AND contrasena='$pass'"
    ) or die("Problemas en el select: " . mysqli_error($conexion));

    if (mysqli_num_rows($admin) > 0) {
        $row = mysqli_fetch_array($admin);
        $nombre = $row[2];
        $apellidos = $row[3];

        session_start();
        $_SESSION["nombre"] = $nombre;
        $_SESSION["apellidos"] = $apellidos;

        header("Location:admincoo.php");
        exit();
    } else {
        
        header("Location: logincoo.php?error=1");
        exit();
    }
?>
