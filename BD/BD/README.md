# Librería Online - Documentación del Sistema

Este documento contiene una **simulación de entrevista** para el levantamiento de requerimientos y la **documentación completa de la base de datos**, incluyendo explicación de tablas, campos, tipos y relaciones.

## 🎙️ Simulación de Entrevista para Recolección de Requerimientos

**entrevistador:** ¿De qué trata su negocio?  
**Cliente:** tenemos una librería en línea donde vendemos libros de distintos autores y categorías. Los clientes pueden registrarse y realizar sus pedidos

**entrevistador:** ¿Quiénes son los usuarios del sistema?  
**Cliente:** Por ahora, solo clientes que se registran para comprar

**entrevistador:** ¿Qué datos se almacenarán de los clientes?  
**Cliente:** Nombre, correo (como usuario), una contraseña segura y dirección de envío

**entrevistador:** ¿Qué información se guarda sobre los libros?  
**Cliente:** Título, ISBN único, precio, stock en inventario y autor

**entrevistador:** ¿Cómo manejan a los autores?  
**Cliente:** Solo guardamos su nombre y nacionalidad

**entrevistador:** ¿Los libros tienen categorías?  
**Cliente:** Sí Un libro puede tener varias categorías como Historia, Ficción, Romance, etc

**entrevistador:** ¿Cómo se registran los pedidos?  
**Cliente:** Un cliente hace el pedido, el sistema guarda la fecha, total y estado Cada pedido contiene uno o varios libros con su cantidad

**entrevistador:** ¿El estado del pedido cambia con el tiempo?  
**Cliente:** Sí es necesario


## Documentación de Tablas y Campos

###  Tabla **autores**

autor_id:  INT, PK, AI , Identificador único del autor
nombre:  VARCHAR(100) , Nombre completo del autor
nacionalidad: VARCHAR(50) , País de origen Opcional

Relación: **1 autor con muchos libros**


###  Tabla **categorias**
 **categoria_id**  INT, PK, AI  Identificador único de la categoría 
 **nombre**  VARCHAR(100), UNIQUE  Nombre de la categoría (no se permiten duplicados) 

Relación: participa en relación **N:N con libros**


###  Tabla **clientes**
 **cliente_id**  INT, PK, AI  ID único del cliente 
 **nombre**  VARCHAR(100)  Nombre del cliente 
 **email**  VARCHAR(150), UNIQUE  Correo usado como login 
 **password_hash**  VARCHAR(255)  Contraseña cifrada 
 **direccion_envio**  TEXT  Dirección completa 

Relación: **1 cliente con muchos pedidos**


###  Tabla **libros**
 Campo  Tipo  Descripción 
 **libro_id**  INT, PK, AI  Identificador único del libro 
 **titulo**  VARCHAR(255)  Título del libro 
 **isbn**  VARCHAR(13), UNIQUE  ISBN estándar internacional 
 **precio**  DECIMAL(10,2)  Precio de venta 
 **stock**  INT  Existencia en inventario 
 **autor_id**  INT, FK  Relación con el autor 

Relación: **librosautor_id con autoresautor_id**


### 5 Tabla **libro_categoria** (Relación N:N)
 Campo  Tipo  Descripción 
 **libro_id**  INT, FK  Referencia al libro 
 **categoria_id**  INT, FK  Referencia a la categoría 

Clave primaria compuesta: **(libro_id, categoria_id)**


### 6 Tabla **pedidos**
 Campo  Tipo  Descripción 
 **pedido_id**  INT, PK, AI  Identificador del pedido 
 **cliente_id**  INT, FK  Cliente que realiza el pedido 
 **fecha_pedido**  DATETIME  Fecha de compra 
 **total**  DECIMAL(10,2)  Total pagado 
 **estado**  ENUM  Estado del pedido 

Relación: **pedidoscliente_id → clientescliente_id**


### 7 Tabla **detalles_pedido**
 Campo  Tipo  Descripción 
 **detalle_pedido_id**  INT, PK, AI  Identificador único del detalle 
 **pedido_id**  INT, FK  Pedido al que pertenece 
 **libro_id**  INT, FK  Libro incluido 
 **cantidad**  INT  Cantidad comprada 
 **precio_unitario**  DECIMAL(10,2)  Precio registrado en el momento

Relación: **N:N entre pedidos y libros**, resuelta correctamente.


## Resumen de Relaciones
 Relación  Tipo  Explicación 

 Autor con Libros  1:N  Un autor puede escribir varios libros 
 Libros con Categorías  N:N  Un libro puede tener varias categorías y viceversa 
 Cliente con Pedidos  1:N  Un cliente puede hacer muchos pedidos .
 Pedidos con Libros  N:N  Un pedido contiene varios libros.


