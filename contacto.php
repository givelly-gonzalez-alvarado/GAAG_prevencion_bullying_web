<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contacto y "Denuncia" Anonima.</title>
    <link rel="stylesheet" href="estilos.css?v=2">
</head>
<body>
    <header>
        <img src="imagenes/contacto.jpeg" alt="Imagen para contacto" class="logo-header">
        <h1>Contacto y Apoyo Escolar</h1>
        <p>No estas solo, envianos un mensaje o reporte de forma segura y anonima.</p>
    </header>
    <main>
        <section>
            <h2>Enviar un mensaje o reporte anonimo</h2>
            <form action="guardar_contacto.php" method="POST">
                <p>Este apartado de nombre es OPCIONAL la ponemos por si haya la ocasion en la que alguien si quiera poner su nombre, TU decides :)</p> 
                <label for="nombre">Nombre(Opcional):</label><br>
                <input type="text" id="nombre" name="nombre" placeholder="(OPCIONAL)"><br><br>

                <label for="mensaje">Escribe tu mensaje, situacion o sugerencia:</label><br>
                <textarea id="mensaje" name="mensaje" rows="5" style="width: 90%; max-width: 400px; padding: 8px; border-radius: 4px; border: 1px solid #ccc;"></textarea><br><br>

                <input type="submit" value="Enviar Mensaje">
            </form>
        </section>

        <!-- ENLACES DE NAVEGACION -->
        <section>
            <h2>Navegacion</h2>
            <ul>
                <li><a href="index.php">← Regresar a la pagina principal</a></li>
                <li><a href="recursos.php">Ir a lineas de ayuda y consejos de prevencion →</a></li>
            </ul>
        </section>
    </main>

    <footer>
        <p>&copy; Ariadne Givelly Gonzalez Alvarado - CBTis 49. Proyecto de prevencion al bullying <3</p>
    </footer>
</body>
</html>