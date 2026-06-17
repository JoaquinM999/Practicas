# Ejercicio 1: Conceptos de Bases de Datos en PHP

### 1. Completar las definiciones:
* **Consulta a una base de datos:** Para inicializar la conexión al servidor MySQL, PHP ofrece la función `mysqli_connect()`.
* Todos sus parámetros son opcionales, pero hay tres de ellos que generalmente son necesarios: **Servidor (host), Usuario (user) y Contraseña (password)**.
* Una vez abierta la conexión, se debe seleccionar una base de datos para su uso, mediante la función `mysqli_select_db()`.
* Esta función debe pasar como parámetro **la variable de conexión activa y el nombre de la base de datos**.
* La función `mysqli_query()` se utiliza para **ejecutar una consulta SQL (SELECT, INSERT, UPDATE, DELETE)**  y requiere como parámetros **la variable de conexión y la cadena de texto con la instrucción SQL**.
* La cláusula `or die()` se utiliza para **detener la ejecución del script y mostrar un mensaje si la función anterior falla**.
* La función `mysqli_error()` se puede usar para **devolver una cadena de texto con la descripción detallada del último error generado por el servidor MySQL**.

### 2. Explicación del código provisto:
El fragmento de código PHP anidado en HTML  realiza lo siguiente:
1. **Bucle de lectura:** Utiliza un bucle `while` que ejecuta la función `mysqli_fetch_array($vResultado)`. Esta función extrae fila por fila los registros obtenidos de una consulta SELECT previa, convirtiéndolos en un array que se guarda en `$fila`.
2. **Renderizado de Tabla:** Por cada iteración del bucle, imprime una fila de tabla HTML (`<tr>`). Dentro de ella, imprime celdas (`<td>`) con los datos de las columnas 0, 1 y 2 del array `$fila` utilizando `echo`.
3. **Limpieza y Cierre:** Una vez que no hay más registros (el bucle termina), se libera la memoria que ocupaba el resultado con `mysqli_free_result($vResultado)` y se cierra la conexión a la base de datos con `mysqli_close($link)`.