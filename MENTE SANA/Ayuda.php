<?php
// Inicia la sesión del usuario.
session_start();

// Genera un token de seguridad CSRF si no existe.
if (empty($_SESSION['csrfToken'])) {
    $_SESSION['csrfToken'] = bin2hex(random_bytes(32));
}
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <!-- Configuración general del documento -->
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Título de la página -->
    <title>Salud Mental Ayax</title>

    <!-- Conexión con la hoja de estilos -->
    <link rel="stylesheet" href="estilos.css">
</head>

<body>

    <!-- Encabezado y menú de navegación -->
    <header>
        <nav class="barraNavegacion">

            <!-- Logotipo de la empresa -->
            <a href="index.html" class="logo">
                <img src="logo2.png" alt="Logo de la empresa">
            </a>

            <!-- Nombre y marca de la empresa -->
            <div class="nombreEmpresa">
                <p>
                    <span class="nombrePrincipal">Mente Sana</span>
                    <span class="nombreMarca">AYAX</span>
                    <span class="nombreSubtitulo">Salud Mental</span>
                </p>
            </div>

            <!-- Opciones del menú principal -->
            <ul class="menu">
                <li><a href="index.html">Inicio</a></li>
                <li><a href="Temas.html">Temas</a></li>
                <li><a href="test.html">Test<br> Emocional</a></li>
                <li><a href="Salud_Fisica.html">Salud Física</a></li>
                <li><a href="Consejos.html">Consejos</a></li>
                <li><a href="Ayuda.php" class="activo">Ayuda</a></li>
                <li><a href="sobre.html">¿Quiénes Somos?</a></li>
            </ul>

        </nav>
    </header>

    <!-- Contenido principal de la página -->
    <main>

        <section class="contenidoAyuda">

            <!-- Imagen de apoyo del apartado de ayuda -->
            <div class="imagenAyuda">
                <img src="ayuda_imagen.jpg" alt="Imagen de ayuda">
            </div>

            <!-- Texto informativo para el usuario -->
            <div class="textoAyuda">

                <h1>No estás solo</h1>

                <h3>
                    Pedir ayuda también es una forma
                    de cuidarte.
                </h3>

                <p>
                    Si te sientes triste, abrumado o con dificultades
                    para manejar tus emociones. Para recibir ayuda
                    puedes registrarte, y nos pondremos en contacto contigo.
                </p>

            </div>

            <!-- Contenedor del formulario de ayuda -->
            <div class="formularioAyuda">

                <!-- Formulario para registrar los datos del usuario -->
                <form action="procesar_formulario.php" method="post">

                    <!-- Campo oculto para proteger contra ataques CSRF -->
                    <input
                        type="hidden"
                        name="csrfToken"
                        value="<?php echo htmlspecialchars($_SESSION['csrfToken']); ?>"
                    >

                    <!-- Campo para ingresar el nombre -->
                    <div class="filaCampo">

                        <label for="nombreUsuario">Nombre:</label>

                        <input
                            type="text"
                            id="nombreUsuario"
                            name="nombreUsuario"
                            placeholder="Escribe tu nombre"
                            required
                        >

                    </div>

                    <!-- Campo para ingresar la edad -->
                    <div class="filaCampo">

                        <label for="edadUsuario">Edad:</label>

                        <input
                            type="number"
                            id="edadUsuario"
                            name="edadUsuario"
                            min="14"
                            max="20"
                            value="17"
                            required
                        >

                    </div>

                    <!-- Lista para seleccionar la carrera técnica -->
                    <div class="filaCampo">

                        <label for="carreraTecnica">Carrera Técnica:</label>

                        <select id="carreraTecnica" name="carreraTecnica">

                            <option value="Po">Programación 🖥️</option>
                            <option value="Dgd">Diseño Gráfico Digital 🖌️</option>
                            <option value="Do">Desarrollo Organizacional 🗃️</option>
                            <option value="Ec">Electrónica 🔌</option>
                            <option value="Mc">Mecatrónica 🤖</option>
                            <option value="Smec">Soporte y Gestión de Tecnologías de la Información 🧑‍🔧</option>

                        </select>

                    </div>

                    <!-- Campo para ingresar el correo electrónico -->
                    <div class="filaCampo">

                        <label for="correoUsuario">Correo Electrónico:</label>

                        <input
                            type="email"
                            id="correoUsuario"
                            name="correoUsuario"
                            placeholder="Escribe tu correo electrónico"
                            required
                        >

                    </div>

                    <!-- Campo para escribir el mensaje -->
                    <div class="filaCampo">

                        <label for="mensajeUsuario">Mensaje:</label>

                        <textarea
                            id="mensajeUsuario"
                            name="mensajeUsuario"
                            rows="3"
                            placeholder="Escribe tus proyectadas"
                            required
                        ></textarea>

                    </div>

                    <!-- Casilla para aceptar el uso de datos personales -->
                    <div class="consentimientoUsuario">

                        <input
                            type="checkbox"
                            name="consentimiento"
                            id="consentimiento"
                            value="1"
                            required
                        >

                        <label for="consentimiento">
                            Acepto el uso de mis datos para atender esta solicitud.
                        </label>

                    </div>

                    <!-- Botón para enviar el formulario -->
                    <div class="filaBoton">

                        <button type="submit" class="botonAyuda">
                            Registrarse
                        </button>

                    </div>

                </form>

            </div>

        </section>

    </main>

    <!-- Pie de página del sitio web -->
    <footer>

        <!-- Nombre y marca de la empresa -->
        <div class="footerMarca">
            Mente Sana <span>AYAX · LOMS</span>
        </div>

        <!-- Frase institucional -->
        <p class="footerFrase">
            Cuidar tu mente es parte de tu bienestar.
        </p>

        <!-- Línea divisoria del pie de página -->
        <div class="footerLinea"></div>

        <!-- Aviso de derechos de autor -->
        <p class="footerCopy">
            © 2026 Mente Sana AYAX · LOMS
            · Todos los derechos reservados.
        </p>

    </footer>

</body>
</html>
