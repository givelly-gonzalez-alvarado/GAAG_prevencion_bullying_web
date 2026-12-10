<!DOCTYPE html>
<html lang="es">
<head>
    <!-- AYUDA PARA QUE SE ACEPTEN Y EN LA PAGINA SE VEAN CARACTERES ESPECIALES, ACENTOS, LETRA Ñ, ETC -->
    <meta charset="UTF-8">
    <!-- AYUDA PARA QUE LA PAGINA SE AJUSTE A DIFERENTES PANTALLAS -->
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- ES EL TITULO QUE APARECE EN LA PESTAÑA DEL NAVEGADOR -->
    <title>Prevención del bullying</title>
    <!-- AQUI SE VINCULA ESTE ARCHIVO CON EL CSS -->
    <link rel="stylesheet" href="estilos.css?v=2">
</head>
<body>
    <!-- AQUI ESTA EL ENCABEZADO -->
    <header>
        <!-- LOGO -->
        <img src="imagenes/bullying.jpeg" alt="Logo Stop Bullying" class="logo-header">
        <!-- TITULO PRINCIPAL DE LA PAGINA -->
        <h1>Stop al Bullying con el CBTis 49</h1>
        <!-- TEXTO DESCRIPTIVO -->
        <p>En el CBTis 49 no humillamos, no excluimos, no nos reímos del otro; aquí nos apoyamos
            y le decimos STOP al Bullying.</p>
    </header>
    
    <main>
        <section>
            <!-- TITULO -->
            <h2>¿Qué es el bullying?</h2>
            <!-- IMAGEN DENTRO DE BODY -->
            <img src="imagenes/images.jpeg" alt="Hablemos del bullying" class="imagen-body">
            <!-- PARRAFO -->
            <p>Es cualquier tipo de maltrato o acoso que está presente de una persona 
                hacia otra dentro de la escuela y en cualquier otro lugar. Pasa normalmente cuando
                alguien se siente superior o más fuerte para lastimar, burlarse 
                o aislar a una persona sin ninguna razón.</p>
        </section>

        <!-- TABLA -->
        <section>
            <h2>Tipos de Acoso Escolar</h2>
            <table>
                <thead>
                    <tr>
                        <th>Categoría</th>
                        <th>Descripción</th>
                        <th>Ejemplo en la Escuela</th>
                    </tr>
                </thead>
                <tbody>   
                    <tr>
                        <td>Físico</td>
                        <td>Agresiones al cuerpo o objetos personales</td>
                        <td>Empujones, malas señas, golpes o esconder mochilas</td>
                    </tr>
                    <tr>
                        <td>Verbal</td>
                        <td>Expresiones para humillar o dañar</td>
                        <td>Poner apodos feos, insultar o hacer burlas</td>
                    </tr>
                    <tr>
                        <td>Ciberacoso</td>
                        <td>Acoso por redes sociales o mensajes</td>
                        <td>Subir fotos sin permiso o difundir chismes</td>
                    </tr>
                </tbody>
            </table>
        </section>

        <!-- SECCION DE FORMULARIO -->
        <section>
            <h2>Formulario Sobre el Bullying Escolar (o fuera de la escuela)</h2>
            <form action="guardar.php" method="POST">
                <p><strong>Datos Personales:</strong></p>
                <label for="fname">Nombre:</label><br>
                <input type="text" id="fname" name="nombre" required placeholder="Escribe tu nombre"><br>
                
                <label for="lname">Apellido:</label><br>
                <input type="text" id="lname" name="apellido" required placeholder="Escribe tu apellido"><br>

                <!-- PREGUNTA 1: RADIO BUTTONS -->
                <p><strong>1. ¿Alguna vez has sufrido bullying?</strong></p>
                <input type="radio" id="p1_si" name="p1" value="Si" required>
                <label for="p1_si">Sí</label><br>
                <input type="radio" id="p1_no" name="p1" value="No">
                <label for="p1_no">No</label>

                <!-- PREGUNTA 2: CHECKBOXES -->
                <p><strong>2. ¿Has presenciado algún tipo de acoso? ¿Cuáles? (Opcional: Puedes seleccionar varias opciones o dejarla en blanco)</strong></p>
                <input type="checkbox" id="p2_1" name="p2[]" value="Fisico">
                <label for="p2_1">Acoso Físico</label><br>
                <input type="checkbox" id="p2_2" name="p2[]" value="Verbal">
                <label for="p2_2">Acoso Verbal</label><br>
                <input type="checkbox" id="p2_3" name="p2[]" value="Ciberacoso">
                <label for="p2_3">Ciberacoso</label><br>

                <!-- PREGUNTA 3: RADIO BUTTONS -->
                <p><strong>3. ¿Alguna vez te han puesto un apodo que te haya hecho sentir mal?</strong></p>
                <input type="radio" id="p3_si" name="p3" value="Si" required>
                <label for="p3_si">Sí</label><br>
                <input type="radio" id="p3_no" name="p3" value="No">
                <label for="p3_no">No</label>

                <!-- PREGUNTA 4: CHECKBOXES -->
                <p><strong>4. ¿Con qué personas te sentirías confiado para hablar si recibes bullying?
                    (Opcional: Puedes seleccionar varias opciones o dejarla en blanco)</strong></p>
                <input type="checkbox" id="p4_1" name="p4[]" value="Mama">
                <label for="p4_1">Mamá</label><br>
                <input type="checkbox" id="p4_2" name="p4[]" value="Papa">
                <label for="p4_2">Papá</label><br>
                <input type="checkbox" id="p4_3" name="p4[]" value="Amigos">
                <label for="p4_3">Amig@s</label><br>
                <input type="checkbox" id="p4_4" name="p4[]" value="Maestros">
                <label for="p4_4">Maestros</label><br>

                <!-- PREGUNTA 5: RADIO BUTTONS -->
                <p><strong>5. ¿Has visto bullying a través de redes sociales?</strong></p>
                <input type="radio" id="p5_si" name="p5" value="Si" required>
                <label for="p5_si">Sí</label><br>
                <input type="radio" id="p5_no" name="p5" value="No">
                <label for="p5_no">No</label>

                <!-- PREGUNTA 6: CHECKBOXES -->
                <p><strong>6. ¿En qué lugar de la escuela consideras que ocurre más acoso?
                    (Opcional: Puedes seleccionar varias opciones o dejarla en blanco)</strong></p>
                <input type="checkbox" id="p6_1" name="p6[]" value="Salon">
                <label for="p6_1">Salón de clases (Aula)</label><br>
                <input type="checkbox" id="p6_2" name="p6[]" value="Pasillos">
                <label for="p6_2">Pasillos</label><br>
                <input type="checkbox" id="p6_3" name="p6[]" value="Cooperativa">
                <label for="p6_3">Cooperativa</label><br>
                <input type="checkbox" id="p6_4" name="p6[]" value="Fuera">
                <label for="p6_4">Fuera de la escuela</label><br>
                <input type="checkbox" id="p6_5" name="p6[]" value="Banos">
                <label for="p6_5">Baños</label><br>

                <!-- PREGUNTA 7: RADIO BUTTONS -->
                <p><strong>7. ¿Alguna vez has defendido a algún compañero que estaba sufriendo acoso?</strong></p>
                <input type="radio" id="p7_si" name="p7" value="Si" required>
                <label for="p7_si">Sí</label><br>
                <input type="radio" id="p7_no" name="p7" value="No">
                <label for="p7_no">No</label>

                <!-- PREGUNTA 8: RADIO BUTTONS -->
                <p><strong>8. ¿Conoces las consecuencias emocionales que puede causar el bullying?</strong></p>
                <input type="radio" id="p8_si" name="p8" value="Si" required>
                <label for="p8_si">Sí, las conozco bien</label><br>
                <input type="radio" id="p8_mas" name="p8" value="Mas o menos">
                <label for="p8_mas">Más o menos</label><br>
                <input type="radio" id="p8_no" name="p8" value="No">
                <label for="p8_no">No las conozco</label>

                <!-- PREGUNTA 9: CHECKBOXES -->
                <p><strong>9. ¿Qué acciones crees que ayudarían a frenar el bullying en la escuela?
                    (Opcional: Puedes seleccionar varias opciones o dejarla en blanco)</strong></p>
                <input type="checkbox" id="p9_1" name="p9[]" value="Platicas">
                <label for="p9_1">Charlas y talleres de conciencia</label><br>
                <input type="checkbox" id="p9_2" name="p9[]" value="Vigilancia">
                <label for="p9_2">Mayor vigilancia por parte de maestros</label><br>
                <input type="checkbox" id="p9_3" name="p9[]" value="Buzon">
                <label for="p9_3">Buzón de denuncias anónimas</label><br>
                <input type="checkbox" id="p9_4" name="p9[]" value="Castigos">
                <label for="p9_4">Sanciones más estrictas para los abusadores</label><br>

                <!-- PREGUNTA 10: RADIO BUTTONS -->
                <p><strong>10. ¿Te gustaría recibir más información o apoyo sobre como prevenir el acoso?</strong></p>
                <input type="radio" id="p10_si" name="p10" value="Si" required>
                <label for="p10_si">Sí</label><br>
                <input type="radio" id="p10_no" name="p10" value="No">
                <label for="p10_no">No</label><br><br>

                <!-- BOTON DE ENVIO -->
                <input type="submit" value="Enviar Encuesta">
            </form>
        </section>

        <section>
            <h2>¿Qué podemos hacer?</h2>
            <ul>
                <li>Si vemos alguna injusticia o burla no reírnos ni mucho menos sumarnos a ella.</li>
                <li>Apoyar a la persona que la esté pasando mal.</li>
                <li>Guardar cualquier evidencia si sufres o te enteraste que alguien sufre de bullying.</li>
                <li>Pide ayuda a un maestro, tutor o prefecto del CBTis 49.</li>
            </ul>
        </section>

        <section>
            <h2>Mensaje para promover el respeto</h2>
            <p>Aprender a convivir con empatía y tolerancia nos beneficia a todos; controla tus emociones
                y aprende que la gente no tiene la culpa de cómo te sientas. Nunca te 
                quedes callado, pedir ayuda a tiempo puede cambiar el día de alguien.</p>
        </section>

        <section>
            <h2>Navegación y Contacto</h2>
            <p>Un mundo donde el respeto sea mutuo es bonito para ti, para mí y para todos. Explora más secciones de nuestra página:</p>
            <ul>
                <li><a href="contacto.php">Enviar un mensaje de contacto / Hablar, no quedarte callado anónimamente</a></li>
                <li><a href="recursos.php">Ver líneas de ayuda y consejos de prevención :)</a></li>
            </ul>
        </section>
    </main>

    <!-- FOOTER CON COPYRIGHT -->
    <footer>
        <p>&copy; Ariadne Givelly Gonzalez Alvarado y Camila Cazares Gama - CBTis 49. Proyecto de prevención al bullying &lt;3</p>
    </footer>
</body>
</html>