# Práctica 4 - Análisis de Fundamentos de PHP

## Parte 1: Sintaxis Básica y Estructuras (Bloque 1)

### Ejercicio 1: Identificación de componentes en el código base 
En base al fragmento provisto en la guía:

1. **Variables y su tipo:** 
   * `$a`: Tipo **boolean** (`TRUE`).
   * `$b`: Tipo **string** (`"xyz"`).
   * `$c`: Tipo **string** (`'xyz'`).
   * `$d`: Tipo **integer** (`12`).
   * `$i`: Parámetro formal dentro de la función `doble()`.
   * `$f`, `$g`: Variables numéricas generadas dinámicamente en la ejecución.

2. **Operadores:** 
   * Asignación: `=`.
   * Aritméticos y concatenación: `*` (multiplicación), `.` (concatenación implícita en echo).
   * Incremento/Asignación compuesta: `+=` , `++` (post-incremento y pre-incremento).
   * Ternario: `? :`.

3. **Funciones y sus parámetros:** 
   * `doble($i)`: Función definida por el usuario. Recibe un parámetro numérico.
   * `gettype($var)`: Función nativa de PHP. Recibe una variable para inspeccionar su tipo.

4. **Estructuras de Control:** 
   * Condicionales simples: `if (is_int($d))` y `if (is_string($a))`.

5. **Salida por pantalla del bloque de tipos:** 
   * `boolean` (por `gettype($a)`) 
   * `string` (por `gettype($b)`) 
   * `string` (por `gettype($c)`) 
   * `integer` (por `gettype($d)`) 

---

### Ejercicio 2: Análisis de Equivalencias de Bucles y Condicionales 

* **Caso a) Equivalencia de bucles `while` y `do-while`:** 
  **No son equivalentes.** * Los primeros dos códigos (`while` estándar y `while` con sintaxis alternativa) se ejecutan mientras `$i <= 10`.
  * El tercer código utiliza una estructura `do-while` cuya condición de salida es `$i < 10`. Además, usa un pre-incremento `++$i`, alterando el valor impreso inicial en comparación a los otros.

* **Caso b) Variaciones de bucles `for`:** 
  **Sí son equivalentes en su salida final.** Todos los bloques imprimen los números del 1 al 10. El tercer y cuarto ejemplo demuestran variaciones avanzadas usando un bucle infinito `for(;;)` roto por una condicional estructurada `break`, técnica común en optimización de sistemas analizada en ingeniería de software.

* **Caso c) `if-elseif` vs `switch`:** 
  **Sí son completamente equivalentes.** Ambos evalúan el valor exacto de la variable `$i` para los casos enteros `0`, `1` y `2`, imprimiendo el mismo mensaje correspondiente.

---

## Parte 2: Arrays y Funciones (Bloque 2)

### Ejercicio 1: Equivalencia en Inicialización de Arrays 
**Sí son equivalentes.** El primer bloque declara un array asociativo completo de forma explícita utilizando el constructor `array()`. El segundo bloque genera exactamente la misma estructura asignando los valores de forma directa clave por clave.