# 📘 Plantilla de Documentación Técnica (README.md)

> **Materia:** Implementación de Aplicaciones Web  
> **Semana 14:** Documentación Técnica, Estructura y Proceso de Despliegue  
> **Instrucciones:** Sustituye los textos entre corchetes `[COMPLETAR AQUÍ]` con la información específica de tu sitio web.

---

## 📌 1. Información General del Proyecto

- **Nombre del Proyecto:** `[CBTis 49 Safe Place]`
- **Institución:** `[Centro Bachillerato Tecnologico industrial y de servicios No. 49]`
- **Equipo de Desarrollo / Autores:**
  - `[Chavez Aguayo Diana Elizabeth - Rol: Líder de Proyecto / Backend]`
  - `[Chavez Aguayo Diana Elizabeth - Rol: Frontend / UI Designer]`
  - `[Ayar Velazquez Ximena - Rol: Base de Datos / QA Tester]`
- **Grupo y Turno:** `[5º Semestre - Grupo E]`
- **Profesor(a):** `[Dunia Luna Martinez]`
- **Enlace al Repositorio en GitHub:** `[https://github.com/DianaChavez09/prevencion_bullying.git]`
- **Enlace al Sitio Web Publicado:** `[https://chavezdiana.infinityfreeapp.com/prevencion_bullying/php/login.php]`

---

## 🎯 2. Descripción General y Propósito del Sitio

### 2.1 ¿Qué es este sitio web?

`[Nuestro proyecto de CBTis 49 Safe Place es una pagina web escolar enfocada en la prevencion y informacion del bullying y ciberbullying dentro de nuestra escuela CBTis 49 asi como promover el respeto, la empatia y la sana convivencia entre los estudiantes. Nuestro propocito es crear conciencia sobre el acoso escolar y brindar orientacion para que los alumnos sepan como prevenirlo, actuar ante ellas y que todos los alumnos se sientan escuchados y respetados de manera anonima. ]`

### 2.2 Problema que resuelve

- `[En CBTis 49 Safe Place buscamos prevenir el bullying y el ciberbullying, dando informacion sobre ello ayudandon a identificar estas situaciones, conocer sus consecuencias y saber como actuar o pedir ayuda cuando se enfrentan a ellas. Tambien buscamos disminuir estas conductas, fomentar el respeto entre compañeros y promover una convivencia escolar sana, segura y libre de cualquier violencia. ]`

### 2.3 Público Objetivo

1. **Estudiantes de 15 a 18 años:** Para prevenir el bullying y ciberbullying, aprender a identificar el acoso y fomentar el respeto entre compañeros.
2. **Docentes y Orientadores:** Para identificar situaciones de acoso, orientar a los estudiantes y promover una convivencia escolar sana y segura.

---

## 💻 3. Requisitos del Sistema y Stack Tecnológico

| Capa / Herramienta       | Tecnología / Programa | Versión Recomendada | Función en el Proyecto                     |
| ------------------------ | --------------------- | ------------------- | ------------------------------------------ |
| **Frontend**             | HTML5, CSS3, JS       | HTML5 / CSS3 / ES6  | Interfaz, diseño y validación visual.      |
| **Backend**              | PHP (PDO)             | PHP 8.2             | Sesiones, validación y seguridad SQLi/XSS. |
| **Base de Datos**        | MySQL / MariaDB       | 10.4+ / 8.0         | Guarda usuarios, denuncias y encuestas.    |
| **Servidor Local**       | XAMPP                 | 8.2.x               | Pruebas locales en `localhost`.            |
| **Hosting Remoto**       | InfinityFree          | Plan gratuito       | Publica el sitio en Internet.              |
| **Gestión BD Remota**    | phpMyAdmin            | 5.2.x               | Administra tablas y registros SQL.         |
| **Transferencia FTP**    | FileZilla             | 3.6x                | Sube archivos al servidor remoto.          |
| **Control de Versiones** | Git / GitHub          | 2.4x                | Historial y respaldo del código.           |
| **Editor de Código**     | VS Code / Antigravity | 1.9x                | Escritura y edición del código.            |

---

## 📂 4. Estructura de Directorios del Proyecto

```text
prevencion_bullying/
├── php/
│   └── index2.php     # Muestra la pagina principal
│   └── registro.php     # Guarda nuevos usuarios
│   └── conexion.php     # Conecta con la base de datos
│   └── contacto.php     # Procesa los mensajes de contacto
│   └── login.php     # Verifica el acceso de usuarios
│   └── denuncias.php     # Procesa los reportes del bullying
│   └── cuestionario.php     # Guarda las respuestas del cuestionario
│   └── biografia.php       # Muestra informacion del proyecto
├── css/
│   └── styles.css           # Define el diseño y colores de la pagina
├── js/
│   └── app.js       # Controla las funciones interactivas
├── img/     # Recursos gráficos optimizados (WebP / JPG)
│   ├── logo-cbtis49.jpg     # Logotipo institucional de la escuela
│   ├── logo.jpeg     # Logo principal del proyecto
│   ├── orientacion-apoyo.jpg     # Imagen relacionada con orientacion y apoyo
│   ├── prevencion-bullying.jpg     # Imagen de prevencion bullying
│   └── bullying.jpg     # Imagen ilustrativa al bullying
│   ├── apoyo-escolar.jpg     # Imagen de apoyo escolar
├── contacto.html     # Muestra el formulario de contacto
├── denuncias.html     # Permite realizar reportes
├── biografia.html     # Explica la historia del proyecto
├── database.sql     # Contiene la creacion de las tablas
└── README.md     # Explica la organizacion del proyecto
```

### Descripción de Archivos Clave:

- **`index2.php`**: Muestra la pagina principal del sistema y permite acceder a sus diferentes apartados.
- **`conexion.php`**: Se encarga de establecer la comunicacion entre el sitio web y la base de datos.
- **`registro.php`**: Permite que los usuarios creen una cuenta para poder entrar a la pagina.
- **`login.php`**: Comprueba que los datos ingresados sean correctos para permitir el acceso a la cuenta.
- **`denuncias.php`**: Recibe y procesa los reportes relacionados con situaciones de bullying.
- **`database.sql`**: Contiene las instrucciones para crear las tablas y organizar la informacion de la base de datos.

---

## 🛠️ 5. Guía de Instalación y Configuración Local (XAMPP)

1. **Clonar Repositorio:**
   ```bash
   cd C:/xampp/htdocs/
   git clone [https://github.com/DianaChavez09/prevencion_bullying.git]
   ```
2. **Iniciar Servidores en XAMPP Control Panel:** Iniciar Apache y MySQL.
3. **Importar Base de Datos:**
   - Entrar a `http://localhost/phpmyadmin`.
   - Crear base de datos local e importar `database.sql`.
4. **Verificar `db.php` Local:**
   ```php
   $host = 'localhost';
   $dbname = 'safe_place';
   $user = 'root';
   $password = '**********';
   ```
5. **Prueba en Navegador:** Abrir `http://localhost/prevencion_bullying/php/login.php`.

---

## 🚀 6. Guía de Despliegue en Producción (InfinityFree + FileZilla)

1. **Crear Base de Datos Remota:** En InfinityFree ⟶ MySQL Databases ⟶ Abrir phpMyAdmin ⟶ Ejecutar script SQL de la tabla.
2. **Actualizar `db.php` para Producción:**
   ```php
   $host     = "sql208.infinityfree.com";
   $dbname   = "if0_43407588_prevencion_bullying";
   $user     = "if0_43407588";
   $password = "********";
   ```
3. **Subir por FTP en FileZilla:**
   - Conectar con Servidor FTP (`ftpupload.net`), Usuario (`epiz_XXXX`), Puerto 21.
   - Transferir todos los archivos locales dentro de la carpeta pública **`htdocs`**.
   - Confirmar que el archivo inicial sea `index.php`.

---

## 🛡️ 7. Arquitectura de Datos y Seguridad Web

### 7.1 Esquema de la Tabla `formulario`

| Campo            | Tipo                                            | Llave                     | Descripción                                 |
| :--------------- | :---------------------------------------------- | :------------------------ | :------------------------------------------ |
| `id`             | `INT`                                           | Primary Key               | Autoincremental, identificador único        |
| `nombre`         | `VARCHAR(80)`                                   | NOT NULL                  | Nombre de la persona que reporta            |
| `tipo`           | `ENUM('Bullying', 'Acoso', 'Amenazas', 'Otro')` | NOT NULL                  | Categoría o tipo de situación reportada     |
| `mensaje`        | `TEXT`                                          | NOT NULL                  | Descripción o detalle del mensaje ingresado |
| `fecha_registro` | `TIMESTAMP`                                     | DEFAULT CURRENT_TIMESTAMP | Fecha y hora del registro automático        |

### 7.1 Esquema de la Tabla `usuarios`

| Campo            | Tipo                      | Llave                     | Descripción                                      |
| :--------------- | :------------------------ | :------------------------ | :----------------------------------------------- |
| `id`             | `INT`                     | Primary Key               | Autoincremental, identificador único del usuario |
| `nombre`         | `VARCHAR(100)`            | NOT NULL                  | Nombre completo del usuario                      |
| `numero_control` | `VARCHAR(20)`             | UNIQUE, NOT NULL          | Número de control único del estudiante o usuario |
| `grupo`          | `VARCHAR(10)`             | NOT NULL                  | Grupo asignado                                   |
| `genero`         | `ENUM('Hombre', 'Mujer')` | NOT NULL                  | Género del usuario                               |
| `correo`         | `VARCHAR(120)`            | UNIQUE, NOT NULL          | Correo electrónico único                         |
| `contrasena`     | `VARCHAR(255)`            | NOT NULL                  | Contraseña almacenada del usuario                |
| `fecha_registro` | `TIMESTAMP`               | DEFAULT CURRENT_TIMESTAMP | Fecha y hora de registro automático              |

### 7.1 Esquema de la Tabla `cuestionario`

| Campo             | Tipo        | Llave                     | Descripción                                           |
| :---------------- | :---------- | :------------------------ | :---------------------------------------------------- |
| `id`              | `INT`       | Primary Key               | Autoincremental, identificador único del cuestionario |
| `respuestas_json` | `TEXT`      | NOT NULL                  | Respuestas guardadas en formato JSON                  |
| `total_si`        | `INT`       | DEFAULT 0, NOT NULL       | Conteo total de respuestas afirmativas ("Sí")         |
| `fecha_registro`  | `TIMESTAMP` | DEFAULT CURRENT_TIMESTAMP | Fecha y hora de registro automático                   |

### 7.2 Medidas de Seguridad

1. **Consultas Preparadas PDO:** Evitan la manipulación directa de sentencias SQL en PHP.
2. **Sanitización XSS:** Aplicación de `htmlspecialchars()` en salidas de texto.
3. **Validación Doble Capa:** HTML5 en cliente + PHP en servidor.

---

## 📊 8. Control de Calidad: Pruebas y Rendimiento

- **Pruebas Funcionales:** Verificación de envíos correctos y bloqueo de campos vacíos.
- **Auditoría Lighthouse:** Puntuación de rendimiento \(\ge 85\), carga \(< 3\) segundos e imágenes optimizadas en WebP.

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

Documentación técnica estructurada para mantener la trazabilidad, seguridad y despliegue del proyecto web.
