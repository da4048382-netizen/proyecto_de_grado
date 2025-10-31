<!DOCTYPE html>
<body>
  <head>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', sans-serif;
        }

        body {
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            background: linear-gradient(135deg, #fff9c4, #fff176, #fffde7); 
            
            position: relative;
            overflow: hidden;
            border: 10px solid #000; 
        }

        
        .bg-logo {
            position: absolute;
            top: 30px;
            width: 100px;
            opacity: 1;
            z-index: 2;
        }

        
        .login-box {
            position: relative;
            width: 400px;
            padding: 40px;
            background: #ffffffcc; 
            border-radius: 12px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.3);
            z-index: 3;
            border: 2px solid #000000; 
            backdrop-filter: blur(6px); 
        }

        h2 {
            color: #000000;
            text-align: center;
            margin-bottom: 35px;
            font-size: 2.2em;
            letter-spacing: 1px;
        }

        .form-group {
            position: relative;
            margin: 30px 0;
        }

        .form-group input {
            width: 100%;
            padding: 15px;
            background: #f9f9f9;
            border: 2px solid #000;
            color: #000;
            font-size: 1em;
            outline: none;
            border-radius: 6px;
        }

        .form-group label {
            position: absolute;
            left: 15px;
            top: -10px;
            background: #ffffff;
            padding: 0 5px;
            font-size: 0.85em;
            color: #333;
        }

        .input-icon {
            position: absolute;
            right: 10px;
            top: 50%;
            transform: translateY(-50%);
            color: #000;
            cursor: help;
        }

        button {
            width: 100%;
            padding: 14px;
            background: #1e88e5;
            color: #ffffff;
            border: 2px solid #000;
            border-radius: 6px;
            cursor: pointer;
            font-size: 1.1em;
            margin-top: 25px;
            transition: 0.3s;
        }

        button:hover {
            background: #1565c0;
        }

        .links {
            margin-top: 25px;
            text-align: center;
        }

        .links a {
            color: #000;
            text-decoration: none;
            font-size: 0.95em;
            margin: 0 15px;
            transition: 0.3s;
        }

        .links a:hover {
            color: #1e88e5;
            text-decoration: underline;
        }
        </style>
        
  <title>Administrador - Seleccionar Día</title>
</head>
<body>

  <h2>Seleccionar Día</h2>
  <form method="GET" action="horario.php">
    <input type="date" name="fecha" required>
    <button type="submit">Ver Horario</button>
  </form>
  
</body>
</html>
