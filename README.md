
# MENTE SANA 
<p>
Este manual se realizó para explicar cómo utilizar la página web Mente Sana AYAX, la cual fue creada con la intención de compartir información sobre la salud mental y la importancia de cuidar nuestras emociones. En esta página los usuarios pueden encontrar diferentes temas, consejos y actividades que les permiten conocer más sobre este tema.

A lo largo del manual se explica cómo entrar a la página y cómo utilizar cada uno de sus apartados, como Inicio, Temas, Test Emocional, Salud Física, Consejos, Ayuda y ¿Quiénes Somos? También se describe para qué sirve cada sección y qué tipo de información se puede encontrar en ellas.

La finalidad es que cualquier persona pueda entender cómo funciona la página y navegar por ella sin dificultades.

</p>


##Index.html
**Crear index de la pagina Mente Sana para que se vea la pantalla principal  ** 



```html
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Salud Mental Ayax</title>
    <link rel="stylesheet" href="estilos.css">
</head>

<body>

    <header>
        <nav class="navbar">

            <!-- Logo a la izquierda -->
            <a href="index.html" class="logo">
                <img src="logo2.png" alt="Logo de la empresa">
            </a>
           
            <div class="nombre_empresa">
                <p>
                    <span class="nombre-principal">Mente Sana</span>
                    <span class="nombre-marca">AYAX </span>
                    <span class="nombre-subtitulo">Salud Mental</span>
                </p>
            </div>

            <!-- Enlaces a la derecha -->
            <ul class="menu">
                <li><a href="index.html" class="activo">Inicio</a></li>
                <li><a href="Temas.html">Temas</a></li>
                <li><a href="test.html">Test<br> Emocional</a></li>
                <li><a href="Salud_Fisica.html">Salud Física</a></li>
                <li><a href="Consejos.html">Consejos</a></li>
                <li><a href="Ayuda.php">Ayuda</a></li>
                <li><a href="sobre.html">¿Quiénes Somos?</a></li>

            </ul>

        </nav>
    </header>

   
<main>
  

    <section class="contenido">
        <div class="texto">
              <h1>Cuida tu mente</h1>
    <h3>
        Bienvenido a Mente Sana Ayax<br>
        Tu bienestar emocional también importa.
    </h3><br><br>
            <h2>¿Qué es la salud mental?</h2>

            <p>
                La salud mental es un estado de bienestar en el que una
                persona puede hacer frente a las demandas de la vida diaria,
                trabajar de manera productiva y contribuir a su comunidad.
                Implica el equilibrio emocional, la capacidad de manejar
                el estrés, mantener relaciones saludables y tomar
                decisiones informadas.
            </p>
        </div>

        <img src="imagen_principal.png" alt="Imagen de salud mental">
        
    
    </section>

    <div class="contenedor-boton">
       
        <button class="boton" onclick="window.location.href='Temas.html'">Conocer Temas</button><br><br>
    
    </div>
    
</main>


    
        
  




<footer>
    <div class="footer-marca">
        Mente Sana <span>AYAX · LOMS</span>
    </div>

    <p class="footer-frase">
        Cuidar tu mente es parte de tu bienestar.
    </p>

    <div class="footer-linea"></div>

    <p class="footer-copy">
        © 2026 Mente Sana AYAX · LOMS
        · Todos los derechos reservados.
    </p>
</footer>



</body>
</html>

```

##Temas.html
**Crear temas.html de la pagina Mente Sana para que el usuario tenga vista de cuales temas hay hanalndo el tema  ** 

```html
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Salud Mental Ayax</title>
    <link rel="stylesheet" href="estilos.css">
</head>

<body>

    <header>
        <nav class="navbar">

            <!-- Logo a la izquierda -->
            <a href="index.html" class="logo">
                <img src="logo2.png" alt="Logo de la empresa">
            </a>
           
            <div class="nombre_empresa">
                <p>
                    <span class="nombre-principal">Mente Sana</span>
                    <span class="nombre-marca">AYAX </span>
                    <span class="nombre-subtitulo">Salud Mental</span>
                </p>
            </div>

            <!-- Enlaces a la derecha -->
            <ul class="menu">
                <li><a href="index.html">Inicio</a></li>
                <li><a href="Temas.html" class="activo">Temas</a></li>
                <li><a href="test.html">Test<br> Emocional</a></li>
                <li><a href="Salud_Fisica.html">Salud Física</a></li>
                <li><a href="Consejos.html" >Consejos</a></li>
                <li><a href="Ayuda.php">Ayuda</a></li>
                <li><a href="sobre.html">¿Quiénes Somos?</a></li>

            </ul>

        </nav>
    </header>
    

   
<main>
  

    <section class="contenido">
        <div class="texto">
              <h1>Temas de salud mental</h1>
    <h3>
        Conoce más sobre los temas que pueden afectar
        tu bienestar emocional<br> y aprende cómo manejarlos.
    </h3><br><br>
          
<div class="contenedor-temas">

    <section class="tarjeta-temas">
        <img src="estres_Escolar.png" class="card_imagen" alt="Estrés escolar">

        <div class="card-body">
            <h4 class="card-title">Estrés Escolar</h4>
            <p class="card-text">
                El estrés escolar es una condición común que afecta a muchos estudiantes. Aprende cómo manejarlo de manera efectiva.
            </p>
            <a href="https://www.psicologiamadrid.es/estres-escola-causas-consecuencias-soluciones-estudiantes-familias/" class="btn_card">Leer más</a><br><br>
        </div>
    </section>

    <section class="tarjeta-temas">
        <img src="ansiedad.png" class="card_imagen" alt="Ansiedad">

        <div class="card-body">
            <h4 class="card-title">Ansiedad</h4>
            <p class="card-text">
                La ansiedad es un trastorno mental común que puede afectar a personas de todas las edades. Aprende cómo manejarla de manera efectiva.
            </p>
            <a href="https://childmind.org/es/articulo/de-que-manera-la-ansiedad-afecta-a-los-adolescentes/" class="btn_card">Leer más</a><br><br>
        </div>
    </section>

    <section class="tarjeta-temas">
        <img src="autoestima.png" class="card_imagen" alt="Autoestima">

        <div class="card-body">
            <h4 class="card-title">Autoestima</h4>
            <p class="card-text">
                La autoestima es una parte importante de la salud mental. Aprende cómo mejorar tu autoestima y sentirte mejor contigo mismo.
            </p>
            <a href="https://www.salutmentalcv.org/importancia-autoestima-adolescencia-analisis-estrategias-intervencion/" class="btn_card">Leer más</a><br><br>
        </div>
    </section>

        <section class="tarjeta-temas">
        <img src="manejo_de_emociones.png" class="card_imagen" alt="Manejo de emociones">

        <div class="card-body">
            <h4 class="card-title">Manejo de emociones</h4>
            <p class="card-text">
                Aprende técnicas efectivas para manejar tus emociones y mantener un equilibrio emocional saludable.
            </p><br>
            <a href="https://linaresnevadopsicologos.com/como-manejar-emociones-fuertes-en-adolescentes/" class="btn_card">Leer más</a>
        </div>
    </section>


</div>

</div>

    
    </section>

</main>

 
</body>



<footer>
    <div class="footer-marca">
        Mente Sana <span>AYAX · LOMS</span>
    </div>

    <p class="footer-frase">
        Cuidar tu mente es parte de tu bienestar.
    </p>

    <div class="footer-linea"></div>

    <p class="footer-copy">
        © 2026 Mente Sana AYAX · LOMS
        · Todos los derechos reservados.
    </p>
</footer>
</html>

```

##Test.html

**Crear un espacio para el bienestar emocional   ** 
```html

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Salud Mental Ayax</title>
    <link rel="stylesheet" href="estilos.css">
</head>

<body>

    <header>
        <nav class="navbar">

            <!-- Logo a la izquierda -->
            <a href="index.html" class="logo">
                <img src="logo2.png" alt="Logo de la empresa">
            </a>
           
            <div class="nombre_empresa">
                <p>
                    <span class="nombre-principal">Mente Sana</span>
                    <span class="nombre-marca">AYAX </span>
                    <span class="nombre-subtitulo">Salud Mental</span>
                </p>
            </div>

            <!-- Enlaces a la derecha -->
            <ul class="menu">
                <li><a href="index.html">Inicio</a></li>
                <li><a href="Temas.html">Temas</a></li>
                <li><a href="test.html" class="activo">Test<br> Emocional</a></li>
                <li><a href="Salud_Fisica.html">Salud Física</a></li>
                <li><a href="Consejos.html">Consejos</a></li>
                <li><a href="Ayuda.php">Ayuda</a></li>
                <li><a href="sobre.html">¿Quiénes Somos?</a></li>

            </ul>

        </nav>
    </header>


    <!-- CONTENIDO PRINCIPAL -->
    <main class="test-emocional">

        <!-- INTRODUCCIÓN -->
        <section class="test-intro">

            <h1>Test de bienestar emocional</h1>

            <h3 >Conoce cómo te has sentido últimamente</h3>

            <p>
                Descubre cómo ha sido tu bienestar durante las últimas
                dos semanas.<br> Responde con sinceridad, pensando en cómo
                te has sentido.<br><br>
            </p>

            <p class="aviso">
                Este cuestionario es una herramienta de autoevaluación.
                No proporciona un diagnóstico psicológico ni sustituye
                la valoración de un profesional de la salud mental.
            </p>

        </section>


        <!-- FORMULARIO -->
        <form id="formTest">

            <p class="instrucciones">
                Selecciona una respuesta para cada afirmación:
            </p>


            <!-- PREGUNTA 1 -->
            <fieldset class="pregunta">

                <div class="titulo-pregunta">
                    Me he sentido alegre y de buen humor.
                </div>

                <label>
                    <input type="radio" name="p1" value="5" required>
                    Todo el tiempo
                </label>

                <label>
                    <input type="radio" name="p1" value="4">
                    La mayor parte del tiempo
                </label>

                <label>
                    <input type="radio" name="p1" value="3">
                    Más de la mitad del tiempo
                </label>

                <label>
                    <input type="radio" name="p1" value="2">
                    Menos de la mitad del tiempo
                </label>

                <label>
                    <input type="radio" name="p1" value="1">
                    Algunas veces
                </label>

                <label>
                    <input type="radio" name="p1" value="0">
                    Nunca
                </label>

            </fieldset>


            <!-- PREGUNTA 2 -->
            <fieldset class="pregunta">

                <div class="titulo-pregunta">
                    Me he sentido tranquilo y relajado.
                </div>

                <label>
                    <input type="radio" name="p2" value="5" required>
                    Todo el tiempo
                </label>

                <label>
                    <input type="radio" name="p2" value="4">
                    La mayor parte del tiempo
                </label>

                <label>
                    <input type="radio" name="p2" value="3">
                    Más de la mitad del tiempo
                </label>

                <label>
                    <input type="radio" name="p2" value="2">
                    Menos de la mitad del tiempo
                </label>

                <label>
                    <input type="radio" name="p2" value="1">
                    Algunas veces
                </label>

                <label>
                    <input type="radio" name="p2" value="0">
                    Nunca
                </label>

            </fieldset>


            <!-- PREGUNTA 3 -->
            <fieldset class="pregunta">

                <div class="titulo-pregunta">
                    Me he sentido activo y con energía.
                </div>

                <label>
                    <input type="radio" name="p3" value="5" required>
                    Todo el tiempo
                </label>

                <label>
                    <input type="radio" name="p3" value="4">
                    La mayor parte del tiempo
                </label>

                <label>
                    <input type="radio" name="p3" value="3">
                    Más de la mitad del tiempo
                </label>

                <label>
                    <input type="radio" name="p3" value="2">
                    Menos de la mitad del tiempo
                </label>

                <label>
                    <input type="radio" name="p3" value="1">
                    Algunas veces
                </label>

                <label>
                    <input type="radio" name="p3" value="0">
                    Nunca
                </label>

            </fieldset>


            <!-- PREGUNTA 4 -->
            <fieldset class="pregunta">

                <div class="titulo-pregunta">
                    Me he despertado sintiéndome descansado.
                </div>

                <label>
                    <input type="radio" name="p4" value="5" required>
                    Todo el tiempo
                </label>

                <label>
                    <input type="radio" name="p4" value="4">
                    La mayor parte del tiempo
                </label>

                <label>
                    <input type="radio" name="p4" value="3">
                    Más de la mitad del tiempo
                </label>

                <label>
                    <input type="radio" name="p4" value="2">
                    Menos de la mitad del tiempo
                </label>

                <label>
                    <input type="radio" name="p4" value="1">
                    Algunas veces
                </label>

                <label>
                    <input type="radio" name="p4" value="0">
                    Nunca
                </label>

            </fieldset>


            <!-- PREGUNTA 5 -->
            <fieldset class="pregunta">

                <div class="titulo-pregunta">
                    Mi vida cotidiana ha estado llena de cosas que me interesan.
                </div>

                <label>
                    <input type="radio" name="p5" value="5" required>
                    Todo el tiempo
                </label>

                <label>
                    <input type="radio" name="p5" value="4">
                    La mayor parte del tiempo
                </label>

                <label>
                    <input type="radio" name="p5" value="3">
                    Más de la mitad del tiempo
                </label>

                <label>
                    <input type="radio" name="p5" value="2">
                    Menos de la mitad del tiempo
                </label>

                <label>
                    <input type="radio" name="p5" value="1">
                    Algunas veces
                </label>

                <label>
                    <input type="radio" name="p5" value="0">
                    Nunca
                </label>

            </fieldset>


            <!-- BOTÓN -->
            <button type="submit" class="btn-test">
                Ver mi resultado
            </button>

        </form>


        <!-- RESULTADO -->
        <section
            id="resultadoTest"
            class="resultado"
            aria-live="polite"
            hidden
        >

            <h2>Tu resultado</h2>

            <p class="puntaje">
                <span id="puntaje"></span>/100
            </p>

            <h3 id="tituloResultado"></h3>

            <p id="mensajeResultado"></p>

            <p id="recomendacion"></p>

            <button
                type="button"
                id="reiniciarTest"
                class="btn-test"
            >
                Volver a realizar el test
            </button>

        </section>

<div class="fuente-test">

    <p>
        Cuestionario WHO-5 de bienestar de la Organización
        Mundial de la Salud.
    </p>

    <p class="nota-test">
        Utilizado con fines educativos e informativos.
    </p>

    <a
        class="enlace-fuente"
        href="https://www.who.int/es/publications/m/item/WHO-UCN-MSD-MHE-2024.01"
        target="_blank"
        rel="noopener"
    >
        Consultar la publicación oficial
    </a>

</div>
        <!-- FUENTE -->
 

    </main>


    <!-- JAVASCRIPT DEL TEST -->
    <script src="test.js"></script>

</body>



<footer>
    <div class="footer-marca">
        Mente Sana <span>AYAX · LOMS</span>
    </div>

    <p class="footer-frase">
        Cuidar tu mente es parte de tu bienestar.
    </p>

    <div class="footer-linea"></div>

    <p class="footer-copy">
        © 2026 Mente Sana AYAX · LOMS
        · Todos los derechos reservados.
    </p>
</footer>
</html>


```

##Salud_Fisica.html

**En esta parte va a venir informacion y como calcular el IMC(Indice de Masa Corporal) y los rangos del IMC**

**Crear un espacio para el bienestar emocional   ** 
```html

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Salud Mental Ayax</title>
    <link rel="stylesheet" href="estilos.css">
</head>

<body>

    <header>
        <nav class="navbar">

            <!-- Logo a la izquierda -->
            <a href="index.html" class="logo">
                <img src="logo2.png" alt="Logo de la empresa">
            </a>
           
            <div class="nombre_empresa">
                <p>
                    <span class="nombre-principal">Mente Sana</span>
                    <span class="nombre-marca">AYAX </span>
                    <span class="nombre-subtitulo">Salud Mental</span>
                </p>
            </div>

            <!-- Enlaces a la derecha -->
            <ul class="menu">
                <li><a href="index.html">Inicio</a></li>
                <li><a href="Temas.html">Temas</a></li>
                <li><a href="test.html">Test<br> Emocional</a></li>
                <li><a href="Salud_Fisica.html" class="activo">Salud Física</a></li>
                <li><a href="Consejos.html" >Consejos</a></li>
                <li><a href="Ayuda.php">Ayuda</a></li>
                <li><a href="sobre.html">¿Quiénes Somos?</a></li>

            </ul>

        </nav>
    </header>
    

    <main>
        <section class="informacion-fisica">

            <div class="contenido-izquierdo">

                <div class="encabezado-fisica">
                    <h1>Salud Física</h1>

                    <h3>Tu cuerpo también necesita cuidado.</h3>

                    <p>
                        Estar bien con tu físico es estar bien con tu mente. Cuídalo.
                        Aquí puedes encontrar información útil y calcular tu IMC.
                    </p>
                </div>

                <div class="informacion-encabezado">
                    <h1>ⓘ Información</h1>
                </div>

                <div class="informacion-fisica-abajo">

                    <div class="contenedor-imagen-fisica">
                        <img src="salud_fisica.png" alt="Imagen principal de Salud Física" class="img-principal-fisica">
                    </div>

                    <div class="informacion-fisica-texto">
                        <h2> ¿Por qué es importante?</h2>

                        <p>Mantener una buena salud te da más energía, mejora tu concentración y te ayuda rendir mejor en la escuela.</p>
                        <br>

                        <h2>Recomendaciones Básicas</h2>

                        <h4>✓ </h4><h3>Lleva alimentación balanceada.</h3>
                        <br><h4>✓ </h4><h3>Has ejercicio regularmente.</h3><br>
                        <h4>✓ </h4><h3>Duerme al menos 8 horas.</h3><br>
                        <h4>✓ </h4><h3>Mantente hidratado.</h3><br>
                        <h4>✓ </h4><h3>Evita el alcohol y el tabaco.</h3>

                    <div class="pequenos-habitos">
                        <div class="manzana-imagen">
                            <img class="img-peso" src="imagen-manzana.png" alt="Imagen del peso">
                        </div>

                        <div class="fila-peso">
                            <strong>¡Pequeños hábitos, grandes cambios!</strong>
<p>Tu salud física también es parte de tu bienestar.</p>
                        </div>
                    </div>
                    </div>
                    </div>

                </div>

            </div>

            <div class="columna-derecha">

                <div class="calculadora-imc-titulo">
                    <h1>▦ Calculadora de IMC</h1>
                </div>

                <div class="calculadora-imc">
                    
                    <h3> El Índice de Masa Corporal (IMC) 
                        te ayuda a saber si tu peso está 
                        en un rango saludable según tu estatura.</h3>

                    <div class="peso">
                        <div class="peso-imagen">
                            <img class="img-peso" src="imagen-peso.png" alt="Imagen del peso">
                        </div>

                        <div class="fila-peso">
                            <label for="peso">Peso (kg)</label><br>
                            <input type="number" id="peso" name="Peso" min="0" step="0.1" max="150" placeholder="Ej. 65" required> <br>
                        </div>
                    </div>

                    <div class="estatura">
                        <div class="peso-imagen">
                            <img class="img-peso" src="estatura-imagen.png" alt="Imagen del peso">
                        </div>

                        <div class="fila-peso">
                            <label for="estatura">Estatura (m)</label><br>
                            <input type="number" id="estatura" name="Estatura" min="0" step="0.01" max="2.10" placeholder="Ej. 1.70" required> <br>
                        </div>
                    </div>
                    
                    <!-- Botón corregido llamando a la función y carga externa del script -->
                    <button class="btn-calcular-imc" onclick="calculaIMC()">Calcular IMC</button>
                    <script src="calculadora.js"></script>
                  
                    
<div class="imc-resultado">

    <div class="peso-imagen">
        <img class="img-peso"
             src="imc-resultado-imagen.png"
             alt="Imagen del resultado">
    </div>

    <div class="fila-peso">
        <p id="resultado-texto">
            Tu resultado aparecerá aquí
        </p>
    </div>

</div>

                    
                    <br>
                    
                    <div class="rangos">
                        <label>Rangos de IMC</label>
                    </div>
                    <div class="contenedor-rangos-imagen">
                        <img src="Leyenda de categorías del IMC.png" alt="Rangos IMC" class="rangos-img">
                    </div>
                </div>

            </div>
        </section>
    </main>



<footer>
    <div class="footer-marca">
        Mente Sana <span>AYAX · LOMS</span>
    </div>

    <p class="footer-frase">
        Cuidar tu mente es parte de tu bienestar.
    </p>

    <div class="footer-linea"></div>

    <p class="footer-copy">
        © 2026 Mente Sana AYAX · LOMS
        · Todos los derechos reservados.
    </p>
</footer>
</body>
</html>


```

##Consejos.html

**Vienen consejos para sentirte mejor y pequeños habitos **

```html

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Salud Mental Ayax</title>
    <link rel="stylesheet" href="estilos.css">
</head>

<body>

    <header>
        <nav class="navbar">

            <!-- Logo a la izquierda -->
            <a href="index.html" class="logo">
                <img src="logo2.png" alt="Logo de la empresa">
            </a>
           
            <div class="nombre_empresa">
                <p>
                    <span class="nombre-principal">Mente Sana</span>
                    <span class="nombre-marca">AYAX </span>
                    <span class="nombre-subtitulo">Salud Mental</span>
                </p>
            </div>

            <!-- Enlaces a la derecha -->
            <ul class="menu">
                <li><a href="index.html">Inicio</a></li>
                <li><a href="Temas.html">Temas</a></li>
                <li><a href="test.html">Test<br> Emocional</a></li>
                <li><a href="Salud_Fisica.html">Salud Física</a></li>
                <li><a href="Consejos.html" class="activo">Consejos</a></li>
                <li><a href="Ayuda.php">Ayuda</a></li>
                <li><a href="sobre.html">¿Quiénes Somos?</a></li>

            </ul>

        </nav>
    </header>
    

    <!-- CONTENIDO PRINCIPAL -->
    <main>

        <section class="contenido">

            <div class="texto">

                <h1>Consejos para sentirte mejor</h1>

                <h3>
                    Pequeños hábitos pueden hacer una gran diferencia
                </h3>

                <br><br>

                <!-- CONSEJO 1 -->
                <div class="mi-contenedor">

                    <img
                        class="imagen_numero_mi_contenedor"
                        src="numero1.png"
                        alt="Número 1">

                    <div class="texto-recomendacion">
                        <h5>Organiza tu tiempo</h5>
                        <p>
                            Prioriza tus tareas y establece horarios de estudio.
                        </p>
                    </div>

                    <img
                        class="imagen_mi_contenedor"
                        src="calendario.png"
                        alt="Calendario">

                </div>

                <br>

                <!-- CONSEJO 2 -->
                <div class="mi-contenedor">

                    <img
                        class="imagen_numero_mi_contenedor"
                        src="numero2.png"
                        alt="Número 2">

                    <div class="texto-recomendacion">
                        <h5>Descansa lo suficiente</h5>
                        <p>
                            Dormir bien mejora tu concentración y estado de ánimo.
                        </p>
                    </div>

                    <img
                        class="imagen_mi_contenedor"
                        src="cama.png"
                        alt="Cama">

                </div>

                <br>

                <!-- CONSEJO 3 -->
                <div class="mi-contenedor">

                    <img
                        class="imagen_numero_mi_contenedor"
                        src="numero3.png"
                        alt="Número 3">

                    <div class="texto-recomendacion">
                        <h5>Practica la respiración</h5>
                        <p>
                            Tómate unos minutos para respirar profundo y relajarte.
                        </p>
                    </div>

                    <img
                        class="imagen_mi_contenedor"
                        src="pulmones.png"
                        alt="Pulmones">

                </div>

                <br>

                <!-- CONSEJO 4 -->
                <div class="mi-contenedor">

                    <img
                        class="imagen_numero_mi_contenedor"
                        src="numero4.png"
                        alt="Número 4">

                    <div class="texto-recomendacion">
                        <h5>Habla con alguien de confianza</h5>
                        <p>
                            Compartir lo que sientes también te ayuda.
                        </p>
                    </div>

                    <img
                        class="imagen_mi_contenedor"
                        src="people.png"
                        alt="Personas conversando">

                </div>

            </div>

        </section>


        <!-- BOTÓN PARA ABRIR EL VIDEO -->
        <div class="ContenedorBoton">

            <button
                class="Boton_consejos"
                onclick="abrirVideo()">

                Realizar actividad

            </button>

        </div>

    </main>


    <!-- VENTANA EMERGENTE DEL VIDEO -->
    <div
        id="ventanaVideo"
        class="modal-video"
        onclick="cerrarAlHacerClickFuera(event)">

        <div class="contenido-video">

            <!-- Botón para cerrar -->
            <button
                class="cerrar-video"
                onclick="cerrarVideo()"
                aria-label="Cerrar ventana">

                &times;

            </button>

            <h2>Actividad de relajación</h2>

            <p>
                Tómate unos minutos para relajarte
                y cuidar tu salud mental.
            </p>

            <!-- VIDEO LOCAL -->
            <div class="contenedor-video">

                <video
                    id="videoActividad"
                    controls
                    playsinline
                    preload="metadata">

                    <source
                        src="Video-Respiracion.mp4"
                        type="video/mp4">

                    Tu navegador no puede reproducir este video.

                </video>

            </div>

        </div>

    </div>




    <!-- JAVASCRIPT -->
    <script>

        // Abrir la ventana y reproducir el video
        function abrirVideo() {

            const ventana = document.getElementById("ventanaVideo");
            const video = document.getElementById("videoActividad");

            ventana.style.display = "flex";

            video.currentTime = 0;

            video.play().catch(function(error) {
                console.log("No se pudo reproducir el video:", error);
            });

        }


        // Cerrar la ventana y detener el video
        function cerrarVideo() {

            const ventana = document.getElementById("ventanaVideo");
            const video = document.getElementById("videoActividad");

            ventana.style.display = "none";

            video.pause();

            video.currentTime = 0;

        }


        // Cerrar al hacer clic fuera de la ventana
        function cerrarAlHacerClickFuera(event) {

            if (event.target.id === "ventanaVideo") {
                cerrarVideo();
            }

        }


        // Cerrar con la tecla Escape
        document.addEventListener("keydown", function(event) {

            if (event.key === "Escape") {
                cerrarVideo();
            }

        });

    </script>

</body>



<footer>
    <div class="footer-marca">
        Mente Sana <span>AYAX · LOMS</span>
    </div>

    <p class="footer-frase">
        Cuidar tu mente es parte de tu bienestar.
    </p>

    <div class="footer-linea"></div>

    <p class="footer-copy">
        © 2026 Mente Sana AYAX · LOMS
        · Todos los derechos reservados.
    </p>
</footer>
</html>

```
##Conclusión 
<p>
Al realizar este proyecto aprendimos más sobre la importancia de cuidar nuestra salud mental y física, así como la manera en que ambas influyen en nuestra vida diaria. La página Mente Sana AYAX fue creada para compartir información que pueda ser útil para los estudiantes, especialmente para quienes forman parte del CECyTE Plantel 01 Oaxaca.

Durante el desarrollo del sitio trabajamos en diferentes apartados, como Temas, Test Emocional, Salud Física, Consejos y ¿Quiénes Somos?, buscando que la información fuera fácil de encontrar y entender.

Como equipo, esperamos que esta página sea de utilidad para los estudiantes y que les ayude a tomar mayor conciencia sobre su bienestar, recordando que cuidar nuestra salud también significa darle importancia a lo que sentimos y pensamos.


</p>


