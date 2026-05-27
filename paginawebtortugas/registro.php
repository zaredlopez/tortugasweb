<?php
// 1. Conexión a la base de datos
$conexion = new mysqli("localhost", "root", "", "lf_tortugas");

if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}

// 2. Recibir los datos del formulario
$user = $_POST['nuevo_usuario'];
$pass = $_POST['nueva_password'];

// 3. Insertar el nuevo usuario en la base de datos
$sql = "INSERT INTO usuarios (usuario, password) VALUES ('$user', '$pass')";

// 4. Comprobar si se guardó correctamente
if ($conexion->query($sql) === TRUE) {
    // Si se guardó, mandamos un mensaje y lo enviamos al login
    echo "<script>
            alert('¡Cuenta creada con éxito! Ahora puedes iniciar sesión.');
            window.location.href = 'index.html';
          </script>";
} else {
    // Si hubo un error (por ejemplo, si la base de datos falló)
    echo "<script>
            alert('Hubo un error al crear la cuenta: " . $conexion->error . "');
            window.location.href = 'registro.html';
          </script>";
}

$conexion->close();
?>