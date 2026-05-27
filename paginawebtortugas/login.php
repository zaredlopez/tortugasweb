<?php
// 1. Conexión a la base de datos local
$conexion = new mysqli("localhost", "root", "", "lf_tortugas");

// Verificar si hay error en la conexión
if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}

// 2. Recibir los datos del formulario HTML
$user = $_POST['usuario'];
$pass = $_POST['password'];

// 3. Consultar la base de datos (buscar si el usuario y contraseña coinciden)
$sql = "SELECT * FROM usuarios WHERE usuario = '$user' AND password = '$pass'";
$resultado = $conexion->query($sql);

// 4. Validar el resultado
if ($resultado->num_rows > 0) {
    // Si hay coincidencias, el login es correcto
    echo "<script>
            alert('¡Bienvenido, login exitoso!');
            window.location.href = 'inicio.html';
          </script>";
} else {
    // Si no hay coincidencias, lo regresamos y le mandamos la señal de error
    header("Location: index.html?error=1");
    exit();
}

// Cerrar la conexión
$conexion->close();
?>