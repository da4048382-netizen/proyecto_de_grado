<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Registro de Estudiante</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', sans-serif;
        }

        body {
            min-height: 100vh;
            background: linear-gradient(135deg, #fff9c4, #fff176, #fffde7);
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 40px;
            position: relative;
        }

        
        

       
        .form-box {
            background: #ffffffcc;
            border: 2px solid #000;
            border-radius: 12px;
            box-shadow: 0 8px 25px rgba(0,0,0,0.25);
            padding: 30px;
            width: 80%;
            max-width: 800px;
            z-index: 3;
        }

        h2 {
            text-align: center;
            font-size: 2em;
            color: #000;
            margin-bottom: 25px;
            padding: 12px;
            border-bottom: 2px solid #000;
        }

        
        table {
            width: 100%;
            border-collapse: collapse;
        }

        td {
            padding: 12px;
            border: 1px solid #000;
        }

        td:first-child {
            width: 45%;
            font-weight: bold;
            background: #fffde7;
        }

        input, select {
            width: 100%;
            padding: 10px;
            border: 2px solid #000;
            border-radius: 6px;
            font-size: 1em;
            outline: none;
        }

        input[type="submit"] {
            background: #1e88e5;
            color: #fff;
            border: 2px solid #000;
            cursor: pointer;
            font-size: 1.1em;
            font-weight: bold;
            transition: 0.3s;
        }

        input[type="submit"]:hover {
            background: #1565c0;
        }
        .bg-logo {
    position: fixed;
    top: 10px;
    right: 10px;
    width: 120px;
    opacity: 0.95;
    z-index: 1000;
}
    </style>
</head>
<body>
    
    <img src="organizacion.JPEG" alt="logo" class="bg-logo">

    
    <div class="form-box">
        <h2>Registro de Estudiante</h2>
        <form action="guardarestu.php" method="POST"enctype="multipart/form-data">
            <table>
                <tr>
                    <td>ID</td>
                    <td><input type="INT" name="ID" required></td>
                </tr>
                <tr>
                    <td>Digite el documento (será su usuario)</td>
                    <td><input type="number" name="documento" required></td>
                </tr>
                <tr>
                    <td>Digite el nombre</td>
                    <td><input type="text" name="nombre" required></td>
                </tr>
                <tr>
                    <td>Digite sus apellidos</td>
                    <td><input type="text" name="apellidos" required></td>
                </tr>
                <tr>
                    <td>Digite la fecha de nacimiento del estudiante</td>
                    <td><input type="Date" name="fecha_nacimiento"></td>
                </tr>
                <tr>
                    <td>Digite el número de teléfono</td>
                    <td><input type="number" name="telefono"></td>
                </tr>
                <tr>
                    <td>Digite el correo del estudiante</td>
                    <td><input type="email" name="correo"></td>
                </tr>
                <tr>
                    <td>Digite la direccion de la residencia del estudiante</td>
                    <td><input type="text" name="direccion"></td>
                </tr>
                <tr>
                    <td>Digite el estrato en el que se encuentra el estudiante </td>
                    <td><input type="text" name="estrato"></td>
                </tr>
                <tr>
                    <td>Digite el grado en el  que se encuentra el estudiante</td>
                    <td><input type="text" name="grado"></td>
                </tr>
                 <tr>
                    <td>Digite la matricula del estudiante</td>
                    <td><input type="text" name="matricula"></td>
                </tr>
                 <tr>
                    <td>Fecha en que se realiza el registro del estudiante</td>
                    <td><input type="Date" name="registro"></td>
                </tr>
                 <tr>
                    <td>Digite el nombre del acudiente legal del estudiante</td>
                    <td><input type="text" name="acudiente"></td>
                </tr>

                <tr>
                    <td>Digite el estado del estudiante</td>
                    <td>
                        <select name="estado">
                            <option value="matriculado">Matriculado</option>
                            <option value="desercion">Deserción</option>
                        </select>
                    </td>
                </tr>
                
                <tr>
                    <td>Tipo de población</td>
                    <td>
                        <select name="poblacion">
                            <option value="desplazado">Desplazado</option>
                            <option value="indigena">Indígena</option>
                            <option value="afrodescendiente">Afrodescendiente</option>
                            <option value="mestizo">Mestizo</option>
                            <option value="otro">Otro</option>
                        </select>
                    </td>
                </tr>
                <tr>
                    <td>Horario en la institución</td>
                    <td><input type="text" name="horario"></td>
                </tr>
                <tr>
                    <td>Digite la contraseña</td>
                    <td><input type="password" name="contrasena" required></td>
                </tr>
                <tr>
                      <td>Foto</td>
                     <td><input type="file" name="foto" id="foto" accept="image/*" required /></td>
                     </tr>

                
                

                <tr>
                    <td>&nbsp;</td>
                    <td><input type="submit" value="Registrar Estudiante"></td>
                </tr>
            </table>
        </form>
    </div>
</body>
</html>
