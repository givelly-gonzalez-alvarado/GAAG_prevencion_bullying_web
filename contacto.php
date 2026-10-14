<?php
//MANDA LLAMAR EL ARCHIVO DE CONEXION A LA BD
require_once "db.php";
//VARIABLE PARA GUARDAR  Y MOSTRAR EL MENSAJE DE CONFIRMACION O ERROR EN LA PAGINA
$confirmacion = "";
//VERIFICA SI EL USUARIO DIO CLIC EN EL BOTON Y ENVIO EL FORMULARIO  (METODO POSTs)
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    //RECIBE EL MENSAJE DEL FORMULARIO Y REMUEVE ESPACIOS EN BLANCO EN LOS EXTREMOS
    $mensaje = trim($_POST["mensaje"] ?? "");
    //VALIDA QUE EL MENSAJE NO ESTE VACIO Y QUE NO EXCEDA LOS 500 CARACTERES  
    if ($mensaje !== "" && mb_strlen($mensaje) <= 500) {
        $sql = "INSERT INTO mensajes (mensaje) VALUES (:mensaje)";
        $stmt = $pdo->prepare($sql);
        //EJECUTA LA CONSULTA ASIGNANDO EL VALOR DE FORMA SEGURA PARA EVITAR INYECCIONES SQL
        $stmt->execute(["mensaje" => $mensaje]);
        //MENSAJE DE EXITO CUANDO SE GUARDA EN LA BD
        $confirmacion = "Gracias. Tu mensaje de convivencia se guardó.";
    } else {
        //MENSAJE EN CASO DE QUE EL TEXTO SEA INVALIDO
        $confirmacion = "Escribe un mensaje de hasta 500 caracteres.";
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <!--PERMITE RECONOCER CARACTERES ESPECIALES, ACENTOS, ETC-->
    <meta charset="UTF-8">
    <!--HACE QUE LA PAGINA SE ADAPTE A DIFERENTES PANTALLAS-->
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!--TITULO QUE APARECE EN LA PESTAÑA DEL NAVEGADOR-->
    <title>Mensaje de convivencia</title>
    <!--VINCULA ESTA PAGINA CON LA HOJA DE ESTILOS-->
    <link rel="stylesheet" href="estilos.css">
</head>
<body>
    <!--ENCABEZADO DE LA PAGINA-->
    <header><h1>Mensaje de convivencia</h1></header>
    <!--CONTENIDO PRINCIPAL-->
    <main>
        <section>
            <!--INSTRUCCIONES DEL FORMULARIO-->
            <p>Escribe una idea general para promover el respeto. No incluyas nombres
            ni información privada ni describas casos reales.</p>
            <!--MOSTRAR MENSAJE DE CONFIRMACION O ERROR-->
            <?php if ($confirmacion !== ""): ?>
                <p><?= htmlspecialchars($confirmacion, ENT_QUOTES, "UTF-8") ?></p>
            <?php endif; ?>
                <!--FORMULARIO DE ENVIO QUE PROCESA LOS DATOS-->
            <form method="post">
                <label for="mensaje">Tu mensaje (máximo 500 caracteres):</label><br>
                <!--CAJA DE TEXTO DONDE EL USUARIO ESCRIBE-->
                <textarea id="mensaje" name="mensaje" maxlength="500"
                    rows="5" required></textarea><br><br>
                    <!--BOTON PARA ENVIAR-->
                <button type="submit">Guardar mensaje</button>
            </form>
            <!--ENLACE PARA REGRESAR A LA PAGINA INICIAL-->
            <p><a href="index.php">Volver al inicio</a></p>
        </section>
    </main>
</body>
</html>
