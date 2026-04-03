<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Registro</title>
  <link rel="stylesheet" href="/css/style.css">
</head>
<body>
  <header>
        <?php include ("navPublicaLogin.php");?>
    </header>
<h2>Registro</h2>
<form id="formRegister">
  <input type="email" id="email" placeholder="Email" required>
  <input type="password" id="password" placeholder="Contraseña" required>
  <button>Registrar</button>
</form>

<a href="/login.php">Ya tienes cuenta? Inicia sesión</a>

<script src="/js/app.js"></script>
</body>
</html>