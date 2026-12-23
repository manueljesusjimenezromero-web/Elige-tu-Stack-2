# Informe de Consultoría Técnica

---

## 1. Cliente vs. Servidor

### 1.1. ¿Cuál es la diferencia entre el código que se ejecuta en el navegador del usuario y el que se procesa en la máquina remota?

Cliente: el navegador descarga y ejecuta HTML, CSS y JS. Ese código es visible para el usuario y permite renderizar la interfaz sin volver a consultar al servidor.

Servidor: recibe la petición HTTP y ejecuta el código de servidor (PHP, Python, Java...). Su código nunca es visible, centraliza los datos y la lógica de negocio, y gestiona la autenticación y los permisos.

### 1.2. ¿Por qué la "regla de oro" de la seguridad web es "nunca confiar en los datos que vienen del cliente"?

Un usuario puede modificar el código del navegador, haciendo que las validaciones en JS sean inseguras. Por eso toda validación de negocio y seguridad debe hacerse en el servidor.

---

## 2. Web Estática vs. Dinámica

Estáticas: entregan el mismo fichero HTML a todos los usuarios, sin ningún procesamiento previo. Son simples y fáciles de cachear, pero inflexibles.

Dinámicas: generan el HTML en el momento de cada petición, adaptando el contenido según el usuario, sus preferencias o los datos almacenados en la base de datos.

Las aplicaciones modernas combinan ambos modelos: una Single Page Application (React, Vue) en el cliente que consume una API REST en el servidor, la cual devuelve datos en JSON en lugar de HTML completo. Así el servidor se centra en los datos y no en la presentación.

### 2.1. ¿Qué ventajas aporta la generación dinámica de páginas web al modelo de negocio del cliente (tienda online) frente a una web estática tradicional?

- Productos, precios y stock salen de la base de datos, sin reeditar ficheros HTML.
- Cada cliente ve su propio carrito, sus pedidos y su área personal.
- Permite registrar pedidos y descontar stock en tiempo real.
- Con miles de productos basta una plantilla, en vez de un .html por producto.

---

## 3. La Infraestructura (Servidores)

### 3.1. ¿Cuál es el rol de un servidor web (como Apache o Nginx)?

Recibe la solicitud. Si es un archivo estático (imagen, CSS), el servidor web lo entrega directamente (lo cual hace rapidísimo). Si es un archivo PHP, se lo envía a PHP-FPM a través de un socket para que este lo procese y le devuelva el resultado.

### 3.2. ¿Por qué es técnicamente mejor utilizar un sistema de ejecución moderno como PHP-FPM (pool de procesos) en lugar del antiguo modelo CGI?

El CGI es simple pero enormemente ineficiente: por cada petición lanza un proceso nuevo del sistema operativo, y crear un proceso tiene un coste altísimo.

PHP-FPM mantiene un pool de procesos PHP siempre listos que se reutilizan entre peticiones. Ese salto, de crear un proceso por petición a tener un pool preparado, supuso una mejora de rendimiento de varios órdenes de magnitud.

Además ofrece una excelente gestión de memoria bajo mucha carga, permite que el servidor web haga lo que mejor sabe hacer (servir archivos estáticos) y admite pools de procesos aislados, útil si se manejan varios sitios web en el mismo servidor por seguridad.

### 3.3. ¿Qué papel juega un framework como Laravel cubriendo tareas propias de un servidor de aplicaciones?

Apache o Nginx sirven contenido HTTP y delegan el procesamiento dinámico a PHP-FPM. Un servidor de aplicaciones gestiona el ciclo de vida de la aplicación, los pools de conexiones a base de datos, las transacciones, la inyección de dependencias y la seguridad, como Tomcat en Java EE. En PHP, Laravel con PHP-FPM cubre muchas de estas responsabilidades a nivel de framework.

---

## 4. Evaluación de Herramientas y Frameworks

### 4.1. ¿Por qué se eligen PHP y Laravel 12 como ecosistema de desarrollo para su proyecto?

Existen otras alternativas de backend como Python/Django, Node.js o Ruby on Rails. Se elige PHP porque aproximadamente el 80 % de los sitios web del mundo lo usan como lenguaje de servidor, lo que garantiza soporte, hosting barato y profesionales disponibles, y porque Laravel es el framework PHP más popular del mundo.

Laravel 12 consolida su posición como el framework PHP más demandado, evolucionando hacia la simplificación, el alto rendimiento y una arquitectura nativa para la nube. Elegirlo es una decisión estratégica fundamentada en la productividad y la seguridad.

### 4.2. Ventajas clave de Laravel 12

Patrón MVC integrado

Laravel 12 implementa una separación radical de responsabilidades: el Modelo (Eloquent ORM) para los datos, la Vista (Blade) para la interfaz y el Controlador orquestando las peticiones HTTP. Esto mejora la mantenibilidad y la escalabilidad del código.

Seguridad por defecto

El framework gestiona protección nativa contra amenazas comunes como XSS, inyecciones SQL y falsificación de peticiones CSRF, sin que se configure explícitamente, lo que garantiza aplicaciones robustas desde el inicio.

---