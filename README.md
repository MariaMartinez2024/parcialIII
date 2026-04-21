# parcialIII
Haremos la entrega del parcial #3 de la materia de programacion 4.

Integrantes:
Carmen Xiomara Hernandez Castillo
Genesis Maribel Cruz Ortiz
Maria Elena Martinez Martinez 


Preguntas: 

1. ¿Cómo manejan la conexión a la BD y qué pasa si algunos de los datos son incorrectos?
   La conexión se maneja mediante el archivo conexion.php, donde se utiliza mysqli_connect() con parámetros de servidor, usuario, contraseña y base de datos.
Si los datos son correctos, la conexión se establece y el sistema puede ejecutar consultas.
Si alguno es incorrecto (por ejemplo, contraseña errónea o base inexistente), la función devuelve false y se detiene el programa con die("Error de conexión: ...").
Justificación: Esta validación evita que el sistema continúe con una conexión inválida y muestra un mensaje claro al desarrollador o usuario para corregir la configuración.

2. ¿Cuál es la diferencia entre $_GET y $_POST en PHP? ¿Cuándo es más apropiado usar cada uno?
$_GET: Envía datos a través de la URL. Es visible y limitado en tamaño. Se usa para consultas rápidas, como filtros o búsquedas.
$_POST: Envía datos en el cuerpo de la petición. No se muestran en la URL y permiten mayor seguridad y volumen de datos. Se usa para formularios de login o inscripción.
Ejemplo real del proyecto:
El login y el formulario de inscripción usan $_POST porque contienen datos sensibles (usuario, contraseña, correo).
Si quisiéramos mostrar un listado filtrado por carrera, podríamos usar $_GET en la URL, por ejemplo: lista.php?carrera=Ingeniería

3. Tu app va a usarse en una empresa de la zona oriental. ¿Qué riesgos de seguridad identificas en una app web con BD que maneja datos de los usuarios? ¿Cómo los mitigarían?
Riesgos principales:
Inyección SQL: Un usuario malintencionado podría manipular consultas.
Exposición de contraseñas: Si se almacenan en texto plano, pueden ser robadas.
Acceso no autorizado: Usuarios sin permisos podrían ingresar datos.
Validación insuficiente: Datos incorrectos o maliciosos podrían dañar la BD.

Mitigación:
Usar sentencias preparadas (mysqli_prepare) para evitar inyección SQL.
Almacenar contraseñas con hash seguro (password_hash).
Implementar roles y sesiones para controlar acceso.
Validar y sanitizar todos los inputs (ejemplo: filter_var para correos).
Configurar el servidor con HTTPS para proteger la transmisión de datos.


diccionario de datos:
| Columna | Tipo de dato | Límite de caracteres | ¿Es nulo? | Descripción                     |
| ---     | ---          | ---                  | ---       | ---                             |
| id      | INT          | -                    | No        | Identificador único del usuario |
| usuario | VARCHAR      | 50                   | No        | Nombre de usuario para login    |
| clave   | VARCHAR      | 50                   | No        | Contraseña del usuario          |


| Columna | Tipo de dato | Límite de caracteres | ¿Es nulo? | Descripción                               |
| ---     | ---          | ---                  | ---       | ---                                       |
| id      | INT          | -                    | No        | Identificador único del estudiante        |
| nombre  | VARCHAR      | 100                  | No        | Nombre completo del estudiante            |
| carrera | VARCHAR      | 100                  | No        | Carrera seleccionada                      |
|modalidad| VARCHAR      | 20                   | No        | Modalidad de estudio (Presencial/Virtual) |
| correo  | VARCHAR      | 100                  | Sí        | Correo electrónico del estudiante         |







