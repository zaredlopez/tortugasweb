<?php
// index.php
session_start();
require 'conexion.php';
$mensaje = '';

// Si el usuario ya tiene sesión iniciada, enviarlo al inicio
if (isset($_SESSION['usuario_id'])) {
    header('Location: inicio.html'); // O inicio.php si decides cambiar su extensión
    exit;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $correo = trim($_POST['correo']);
    $password = $_POST['password'];

    $sql = "SELECT id, nombre, password FROM usuarios WHERE correo = :correo";
    $stmt = $conexion->prepare($sql);
    $stmt->bindParam(':correo', $correo);
    $stmt->execute();
    $usuario = $stmt->fetch(PDO::FETCH_ASSOC);

    // Verificar si el usuario existe y la contraseña es correcta
    if ($usuario && password_verify($password, $usuario['password'])) {
        // Variables de sesión
        $_SESSION['usuario_id'] = $usuario['id'];
        $_SESSION['usuario_nombre'] = $usuario['nombre'];
        
        // Redirigir al panel principal
        header('Location: inicio.html');
        exit;
    } else {
        $mensaje = "Correo o contraseña incorrectos.";
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LF Tortugas - Iniciar Sesión</title>
    <link rel="stylesheet" href="estilos.css">
    <link rel="stylesheet" href="autenticacion.css">
</head>
<body>
<header>
    <div class="container header-content">
        <h1>LF Tortugas</h1>
    </div>
</header>

<main class="container">
    <div class="auth-wrapper">
        <section class="auth-tarjeta">
            <h2>Iniciar Sesión</h2>
            <p class="subtitulo">Ingresa tus credenciales para acceder al portal</p>
            
            <?php if(!empty($mensaje)): ?>
                <p style="color: #d9534f; font-weight: bold; margin-bottom: 15px;"><?php echo $mensaje; ?></p>
            <?php endif; ?>

            <form action="index.php" method="POST">
                <div class="form-group">
                    <label for="login-correo">Correo Electrónico</label>
                    <input type="email" id="login-correo" name="correo" required placeholder="ejemplo@correo.com">
                </div>
                
                <div class="form-group">
                    <label for="login-password">Contraseña</label>
                    <input type="password" id="login-password" name="password" required placeholder="********">
                </div>
                
                <button type="submit" class="auth-btn">Entrar al Portal</button>
            </form>
            
            <p class="auth-cambio-pantalla">
                ¿Aún no tienes cuenta? <a href="registro.php" class="auth-link">Regístrate aquí</a>
            </p>
        </section>
    </div>
</main>
</body>
</html>