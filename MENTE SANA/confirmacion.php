
<?php

// Inicia la sesión para acceder a las variables almacenadas.
session_start();

// Verifica que el formulario se haya procesado correctamente.
if (empty($_SESSION['formOk'])) {

    // Redirige al usuario si no existe una confirmación de registro.
    header('Location: Ayuda.php');
    exit;
}

// Elimina la confirmación del formulario para evitar reutilizarla.
unset($_SESSION['formOk']);

// Obtiene el estado del envío del correo electrónico.
$correoEnviado = $_SESSION['mailOk'] ?? false;

// Elimina el estado del correo después de obtener su valor.
unset($_SESSION['mailOk']);

?>

<!DOCTYPE html>
<html lang="es">

<head>

    <!-- Configuración de caracteres y adaptación a dispositivos -->
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Título de la página de confirmación -->
    <title>Solicitud recibida - Mente Sana AYAX</title>

    <!-- Conexión con la hoja de estilos -->
    <link rel="stylesheet" href="estilos.css">

</head>

<body>

    <!-- Contenido principal de confirmación -->
    <main style="max-width:700px; margin:60px auto; padding:25px; text-align:center;">

        <!-- Mensaje principal de confirmación -->
        <h1>¡Solicitud recibida!</h1>

        <!-- Información sobre el registro realizado -->
        <p>
            Gracias por comunicarte con Mente Sana AYAX.
            Tu registro se guardó correctamente.
        </p>

        <!-- Muestra un aviso si no se pudo enviar el correo -->
        <?php if (!$correoEnviado): ?>

            <p>
                El registro se guardó, pero no se pudo enviar
                la notificación por correo.
            </p>

        <?php endif; ?>

        <!-- Enlace para regresar a la página principal -->
        <a
            href="index.html"
            style="display:inline-block; background:#00b881;
            color:white; padding:13px 25px; text-decoration:none;
            border-radius:6px;"
        >
            Volver al inicio
        </a>

    </main>

</body>
</html>
