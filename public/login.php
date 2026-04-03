<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Inicio Sesion</title>
  <link rel="stylesheet" href="/css/style.css">
</head>
<body>
    <header>
        <?php include ("navPublicaLogin.php");?>
    </header>


<h2>Login</h2>
<form id="formLogin">
  <input type="email" id="loginEmail" placeholder="Email" required>
  <input type="password" id="loginPassword" placeholder="Contraseña" required>
  <button>Entrar</button>
</form>

<a href="/register.php">¿No tienes cuenta? Regístrate</a>

<script src="/js/app.js"></script>
</body>
</html>