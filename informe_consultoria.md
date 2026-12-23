# Informe de Consultoría Técnica

---

## 1. Cliente vs. Servidor

### 1.1. ¿Cuál es la diferencia entre el código que se ejecuta en el navegador del usuario y el que se procesa en la máquina remota?

En el cliente, el navegador ejecuta HTML, CSS y JavaScript. Ese código está a la vista de cualquiera, pero permite que la interfaz responda sin volver a consultar al servidor.

En el servidor se ejecuta el código de servidor (PHP, Python, Java...) y lo que sale es ya HTML. Su código nunca se ve, y ahí conviene dejar lo importante: los datos, la lógica de negocio, la autenticación y los permisos.

### 1.2. ¿Por qué la "regla de oro" de la seguridad web es "nunca confiar en los datos que vienen del cliente"?

Porque el cliente no es nuestro: el usuario puede editar el HTML o desactivar JavaScript, así que cualquier validación hecha solo en el navegador se puede saltar. Sirve para avisar, pero la comprobación que decide va siempre en el servidor.

---

## 2. Web Estática vs. Dinámica

Una web estática entrega el mismo fichero HTML a todos, sin procesarlo. Es rápida y fácil de cachear, pero no se adapta a nadie.

Una web dinámica genera el HTML en cada petición, según el usuario o los datos de la base de datos.

Hoy suelen mezclarse: una SPA (React, Vue) en el cliente que consume una API REST, la cual devuelve JSON en vez de HTML completo. Así el servidor se ocupa de los datos y no de la presentación.

### 2.1. ¿Qué ventajas aporta la generación dinámica de páginas web al modelo de negocio del cliente (tienda online) frente a una web estática tradicional?

- Productos, precios y stock salen de la base de datos, sin reeditar ficheros HTML.
- Cada cliente ve su propio carrito, sus pedidos y su área personal.
- Se pueden registrar pedidos y descontar stock en tiempo real.
- Con miles de productos basta una plantilla, en vez de un .html por producto.

---

## 3. La Infraestructura (Servidores)

### 3.1. ¿Cuál es el rol de un servidor web (como Apache o Nginx)?

Recibe la solicitud y decide qué hacer con ella. Si es un archivo estático lo entrega tal cual, y por eso es tan rápido: no interpreta nada. Si es PHP, se lo pasa a PHP-FPM por un socket para que lo procese y le devuelva el resultado.

### 3.2. ¿Por qué es técnicamente mejor utilizar un sistema de ejecución moderno como PHP-FPM (pool de procesos) en lugar del antiguo modelo CGI?

El CGI lanza un proceso nuevo por cada petición, y abrir un proceso cuesta caro. Un paso intermedio fue mod_php, que mete el intérprete dentro de Apache; sigue siendo lo que trae XAMPP, pero en producción se ha dejado de lado por seguridad.

PHP-FPM mantiene un pool de procesos siempre listos que se reutilizan entre peticiones, lo que mejoró el rendimiento en varios órdenes de magnitud. Además gestiona mejor la memoria bajo carga y admite pools aislados si conviven varios sitios en la misma máquina.

### 3.3. ¿Qué papel juega un framework como Laravel cubriendo tareas propias de un servidor de aplicaciones?

Apache y Nginx sirven HTTP y delegan lo dinámico en PHP-FPM; de la aplicación no se ocupan. Un servidor de aplicaciones sí: ciclo de vida de la aplicación, pools de conexiones a base de datos, transacciones, inyección de dependencias y seguridad, como Tomcat en Java EE. En PHP ese papel lo cubre Laravel desde el propio framework, así que no hace falta uno aparte.

---

## 4. Evaluación de Herramientas y Frameworks

### 4.1. ¿Por qué se eligen PHP y Laravel 12 como ecosistema de desarrollo para su proyecto?

Django, Node.js o Ruby on Rails son alternativas válidas. Recomendamos PHP por una razón práctica: lo usa cerca del 80 % de los sitios web del mundo, lo que significa soporte, hosting barato y profesionales fáciles de encontrar. Y dentro de PHP, Laravel es el framework más popular.

Laravel 12 evoluciona hacia la simplificación, el alto rendimiento y una arquitectura pensada para la nube. No es moda: es productividad y seguridad.

### 4.2. Ventajas clave de Laravel 12

**Patrón MVC integrado.** El Modelo (Eloquent ORM) lleva los datos, la Vista (Blade) la interfaz y el Controlador las peticiones HTTP. El código queda más fácil de mantener y escalar.

**Seguridad por defecto.** Protege de serie frente a XSS, inyecciones SQL y CSRF sin configurar nada. En una tienda que maneja pedidos y datos de clientes, eso pesa.

**Ecosistema.** Artisan genera código desde la consola, las migrations versionan el esquema de la base de datos, los middleware centralizan la autenticación, y paquetes como Breeze o Sanctum evitan partir de cero.

---