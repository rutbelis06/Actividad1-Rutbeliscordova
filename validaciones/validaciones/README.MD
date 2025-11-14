# Validación Básica Anti-Inyección SQL (SQL Injection)

Este script de PHP demuestra una técnica fundamental de **validación y sanitización** al combinar un ciclo (`foreach`) y una condicional (`if`) para inspeccionar el *input* del usuario en busca de palabras clave potencialmente maliciosas.La principal problemática de seguridad que este código ayuda a solucionar es la defensa contra la **Inyección SQL (SQL Injection)** en su fase más temprana (la validación del *input*).

Si un atacante intenta enviar texto que, en lugar de ser un simple dato, contiene comandos SQL (**DROP TABLE**, **SELECT * FROM**). Si este texto se utiliza directamente en una consulta a la base de datos (BD), el atacante puede modificar, leer o destruir datos.


El código utiliza el ciclo foreach para iterar eficientemente a través de una lista predefinida de palabras clave SQL peligrosas. se verifica repetidamente si alguna de estas palabras prohibidas está presente en el input del usuario. Si se encuentra una coincidencia, el input se marca como inseguro y se rechaza para prevenir ataques de inyección SQL;

 si el ciclo finaliza sin encontrar amenazas, el input es considerado seguro y se somete a una sanitización básica antes de su procesamiento posterior.

## Aplicación en Entornos Empresariales

En un entorno empresarial de desarrollo web, esta técnica se utilizaría como una **capa de seguridad inicial**, aunque nunca como la única defensa.

### Integración con Sentencias Preparadas (Best Practice): 
Aunque este script es útil para filtrar inputs maliciosos obvios, la **defensa primaria** contra la Inyección SQL en cualquier entorno profesional son las **Sentencias Preparadas** (o *Prepared Statements*).

**Conclusión** La combinación de la **validación preventiva (con ciclos y condicionales)** más el uso obligatorio de **Sentencias Preparadas** forma una defensa robusta de "seguridad en profundidad" para proteger la integridad de la base de datos de la organización.