# 📘 Plantilla de Documentación Técnica (README.md)
> **Materia:** Implementación de Aplicaciones Web  
> **Semana 14:** Documentación Técnica, Estructura y Proceso de Despliegue  

---

## 📌 1. Información General del Proyecto

* **Nombre del Proyecto:** `[Stop al bullying con el CBTis 49]`
* **Institución:** `[Centro de Bachillerato Tecnologico Industrial y de Servicios No.49 (CBTis 49)]`
* **Equipo de Desarrollo / Autores:**
  * `[Gonzalez Alvarado Ariadne Givelly - Rol: Líder de Proyecto / Backend]`
  * `[Cazares Gama Camila - Rol: Frontend / UI Designer]`
* **Grupo y Turno:** `[5to Semestre - Grupo F (T/M)]`
* **Profesor(a):** `[Dunia Luna Martinez]`
* **Enlace al Repositorio en GitHub:** https://github.com/givelly-gonzalez-alvarado/GAAG_prevencion_bullying_web.git
* **Enlace al Sitio Web Publicado:** http://misuperproyecto.infinityfreeapp.com

---

## 🎯 2. Descripción General y Propósito del Sitio

### 2.1 ¿Qué es este sitio web?
`[Stop al bullying con el CBTis 49 es una pagina que tiene la finalidad de hacer consientes a los alumnos de que si estan sufriendo bullying o algun otro tipo de bullying como lo es el ciberacoso, acoso verbal, acoso fisico, sepan que tienen derecho de hablarlo para que puedan recibir la ayuda que necesitan, en esta pagina existen lineas de ayuda, consejos para esas personas que no saben como actuar, tambien se encuentra un formulario donde nos hacen conocer distintas situaciones de las personas, al igual que un espacio donde pueden expresarse por medio de un mensaje, ya sea para contar lo que sienten o dar un consejo, al igual que tambien existe una tabla donde se da a conocer la descripcion de cada tipo de acoso, para aquellas personas que no saben reconocerlo. En resumen, esta pagina se creo para poder promover el respeto, la empatia y poder convivir sanamente y ayudar a quien lo necesita. ]`

### 2.2 Problema que resuelve
* `[FORMULARIO Y MENSAJES: El formulario brinda una forma segura al usuario de dar a conocer un poco de su situacion, y es anonimo para que el usuario pueda reportar su situacion en confianza y sin miedo de ser expuesto o juzgado al contarlo.]`
* `[RECURSOS INFORMATIVOS Y LINEAS DE AYUDA: Los recursos dan a conocer al usuario los tipos de acoso para que aprendan a diferenciarlos y sepa si esta pasando por alguno, y las lineas de ayudan a que sepan con quien comunicarse para cualquier situacion, al igual que da informacion respecto a algunos pasos para seguir si estas sufriendo bullying y que la persona no se sienta perdida sin saber que hacer.]`

### 2.3 Público Objetivo
1. **Estudiantes de 15 a 18 años:** Para aprender mas sobre el bullying, consultar lineas de apoyo para saber con quien acudir, responder la encuesta y enviar mensajes anonimos para saber su contexto de vida respecto a eso.
2. **Docentes, tutores y padres de familia:** Para dar a conocer mas sobre el contexto sobre el bullying en el plantel, tomar medidas y dar seguimiento a los casos recibidos que se dan a conocer.  

---

## 💻 3. Requisitos del Sistema y Stack Tecnológico

|   Capa / Herramienta     | Tecnología / Programa | Versión Recomendada | Función en el Proyecto |
| :--- | :--- | :--- | :---|
| **Frontend**             |HTML5 Y CCS3           |HTML5 Y CSS3         |Estructura de la pagina, formulario, colores pasteles, tablas y diseño adaptable a celular y computadora                
| **Backend**              |PHP (PDO)              |PHP 8.X              |Recibe los datos del formulario, los "limpia" para evitar los ataques y los manda a la BD                         
| **Base de Datos**        |MySQL Y MARIADB        |MySQL 8.0            |Guarda las respuestas de la encuesta (formulario) y los mensajes (mensajes_contacto)                      
| **Servidor Local**       |XAMPP (APACHE Y MySQL) |v3.3.0               |Sirve para probar la pagina y la BD antes de subirla a internet  
| **Hosting Remoto**       |INFINITYFREE           |Plan gratuito        |Es el servidor gratuito en internet donde quedo publicada la pagina (misuperproyecto.infinityfreeapp.com)                        
| **Gestión BD Remota**    |PHPMyADMIN             |v4.9 /v5.x           |Sirve para crear las tablas y revisar los mensajes guardados en el servidor (sql305.infinityfree.com)                        
| **Transferencia FTP**    |ADMINISTRADOR DE 
                           ARCHIVOS DE INFINITYFREE
                           (FILE MANAGER)          |versionWeb(navegador)|Sirvio para subir directamente desde el nageador todos nuestros archivos php y la carpeta imagenes, hacia la carpeta publica htdocs                     
| **Control de Versiones** |GIT Y GITHUB           |git2.4x              |Guarda los cambios que vamos haciendo en el codigo para trabajar en equipo sin perder nada.                       
| **Editor de Código**     |VISUAL STUDIO CODE     |v1.9x                |Programa donde escribimos y editamos todo el codigo.                        

---

## 📂 4. Estructura de Directorios del Proyecto

```text
GAAG_prevencion_bullying/
├── imagenes/                      #Recursos graficos del sitio web
│   ├──bullying.jpeg               #Logo principal "stop bullying"
│   ├──contacto.jpeg               #logo de la sesion de contacto
│   ├──images.jpeg                 #imagen formativa "que es el bullying"
│   └──recursos.jpeg               #logo para la seccion de apoyo
├──contacto.php                    #Formulario de contacto y reporte anonimo
├── db.php                         #Archivo de la conexion PDO a Mysql
├── estilos.css                    #Hoja de estilos visuales y diseño
├── guardar.php                    #Script PHP que valida y guarda la encuesta
├── guardar_contacto.php           #Script PHP que valida y guarda los mensajes
├── index.php                      #Pagina principal con informacion y encuesta
├── recursos.php                   #Seccion de lineas de ayuda y consejos
├── .gitignore                     #Exclusion de archivos sensibles o temporales en git 
├── README.md                      #Documentacion tecnica oficial del proyecto 
```

### Descripción de Archivos Clave:
* **`index.php`**:      Pagina principal donde esta el objetivo del proyecto, una tabla de los tipos de acoso y el formulario de 10 preguntas
* **`db.php`**:         Establece la conexion segura hacia la BD de MySQL por medio de la extension PDO utilizando UTF8 
* **`contacto.php`**:   Permite al usuario enviar reportes o mensajes con opcion de ser anonimo
* **`recursos.php y estilos.css`**: Muestra telefonos y lineas de ayuda contra el acoso y estilos.css hace el diseño de todo el sitio.    

---

## 🛠️ 5. Guía de Instalación y Configuración Local (XAMPP)

1. **Clonar Repositorio:**
   ```bash
   cd C:/xampp/htdocs/
   git clone https://github.com/givelly-gonzalez-alvarado/GAAG_prevencion_bullying_web.git
   ```
2. **Iniciar Servidores en XAMPP Control Panel:** Iniciar Apache y MySQL.
3. **Importar Base de Datos:**
   * Entrar a `http://localhost/phpmyadmin`.
   * Crear base de datos local gaag_cbtis_bullyin e importar gaag_cbtis__bullying.sql
4. **Verificar `db.php` Local:**
   ```php
   $host = 'localhost';
   $dbname = 'gaag_cbtis__bullying';
   $user = 'root';
   $password = '';
   ```
5. **Prueba en Navegador:** Abrir http://localhost/GAAG_prevencion_bullying/index.php.

---

## 🚀 6. Guía de Despliegue en Producción (InfinityFree + Administrador de Archivos Web)

1. **Crear Base de Datos Remota:** En InfinityFree ⟶ MySQL Databases ⟶ Crear la base if0_43254043_GAAG_prevencion_bullying22 ⟶ Abrir PHPMyadmin ⟶ Importar gaag_cbtis_bullying.sql .
2. **Actualizar `db.php` para Producción:**
   ```php
   $host     = "sql305.infinityfree.com";
   $dbname   = "if0_43254043_GAAG_prevencion_bullying22";
   $user     = "if0_43254043";
   $password = "CLAVE_ASIGNADA";
   ```
3. **Subir archivos mediante el administrador de archivos (File Manager):**
   * Entrar al panel de infinityfree y abrir el administrador de archivos 
   * Transferir todos los archivos locales dentro de la carpeta publica htdocs
   * Confirmar que el archivo inicial sea index.php y verificar el acceso en http://misuperproyecto.infinityfreeapp.com

---

## 🛡️ 7. Arquitectura de Datos y Seguridad Web

### 7.1 Esquema de la Tabla 1 `mensajes_contacto`
|    Campo  |       Tipo     |     Llave   |           Descripción            |
| :---      | :---           | :---        | :---                             |
| `id`      | `INT`          | Primary Key | Autoincremental                  |
| `nombre`  | `VARCHAR(50)`  | NOT NULL    | Nombre del usuario o anonimo     |
| `mensaje` | `VARCHAR(500)` | NOT NULL    | Texto ingresado por el usuario   |
| `fecha`   | `TIMESTAMP`    | DEFAULT     | Timestamp de registro automatico |

### 7.2 Esquema de la Tabla 2 `formulario`
|    Campo  |       Tipo     |     Llave   |           Descripción                       |
| :---      | :---           | :---        | :---                                        |
| `id`      | `INT`          | Primary Key | Autoincremental                             |
| `nombre`  | `VARCHAR(100)` | NOT NULL    | Nombre del estudiante                       |
| `apellido`| `VARCHAR(100)` | NOT NULL    | Apellido del estudiante                     |
| `p1`a`p10`| `VARCHAR(255)` | NOT NULL    | Respuesta de las 10 preguntas de la encuesta|

### 7.3 Medidas de Seguridad
1. **Consultas Preparadas PDO:** Evitan la manipulación directa de sentencias SQL en PHP.
2. **Sanitización XSS:** Aplicación de `htmlspecialchars()` en salidas de texto.
3. **Validación Doble Capa:** HTML5 en cliente + PHP en servidor.

---

## 📊 8. Control de Calidad: Pruebas y Rendimiento

* **Pruebas Funcionales y de seguridad:** Verificacion de envios correctos, bloqueo de campos vacios y limite de 500 caracteres.
* **Rendimiento y diseño:** Tiempo de carga rapida en menos de 5 segundos y correcta visualizacion en la computadora y en los celulares.

---

## 🔄 9. Flujo de Trabajo con Git y GitHub

```bash
git status
git add .
git commit -m "Semana 14: Finaliza documentación técnica README.md"
git push origin main
```

---

## 📝 10. Conclusiones

En conclusion este proyecto nos sirvio para aprender como realizar paginas web desde el interior de los codigos hasta ponerla en internet para que cualquier persona pueda verla. Nosotras teniamos la idea de que era mas sencillo, no contabamos con que detras de una pagina bonita en internet, habia toda una estructura definida paso por paso y que no es solo presionar un boton que diga "publicar en internet", si no que es todo un proceso donde no solo trabajas con una herramienta, si no que todo este proceso lleva de la mano mas de ellas. Este proyecto tambien nos hara tener a nosotras mas empatia por las personas al conocer su contexto de vida o por lo que estan pasando respecto al bullying o cualquier agresion por medio de los mensajes. Esperemos que todo funcione bien y que las personas que ingresen a nuestra pagina se sientan en confiadas. 
ATTE: Ariadne Gonzalez y Camila Cazares <3.
