# 🚀 Guía Completa de Funcionamiento: Market Comparison

He desarrollado este proyecto para ser una solución robusta, visualmente atractiva y totalmente funcional. A continuación, detallo cómo está construido cada componente para que entiendas su funcionamiento interno y puedas mostrarlo o expandirlo fácilmente.

## 📂 Estructura del Proyecto

El código está organizado de manera modular para separar la lógica de negocio de la interfaz visual:

```text
C:/xampp/htdocs/MARKET/
├── database.sql           # Esquema completo de la base de datos y datos demo.
└── src/
    ├── assets/             # Recursos estáticos (imágenes, iconos).
    ├── auth/               # Gestión de acceso y seguridad.
    │   ├── login.php       # Pantalla de inicio de sesión premium.
    │   ├── register.php    # Creación de nuevas cuentas de usuario.
    │   └── logout.php      # Finalización segura de sesión.
    ├── config/             # Configuración del núcleo.
    │   └── database.php    # Conexión PDO y funciones globales de seguridad.
    └── usuariopanel/       # Núcleo de la aplicación (Dashboard).
        ├── layout.php      # Plantilla compartida (Sidebar + Topbar).
        ├── index.php       # Dashboard principal con estadísticas.
        ├── productos.php   # Gestión CRUD de productos.
        ├── comparaciones.php # Análisis comparativo de precios.
        ├── favoritos.php   # Lista de deseos y productos guardados.
        ├── micuenta.php    # Edición de perfil y cambio de contraseña.
        ├── configuracion.php # Ajustes y preferencias.
        ├── ajax_favorito.php # Micro-servicio para favoritos sin recarga.
        ├── style.css       # Sistema de diseño completo (CSS puro).
        └── main.js         # Lógica de interacciones y animaciones.
```

---

## 🗄️ Arquitectura de la Base de Datos

He diseñado un modelo relacional en MySQL que permite gestionar múltiples usuarios de forma independiente:

1.  **`users`**: Almacena los perfiles de usuario. Las contraseñas se guardan mediante `BCRYPT` (hash), nunca en texto plano.
2.  **`products`**: El corazón del sistema. Guarda el nombre, precio, tienda y categoría. Está vinculado al `user_id` para que cada usuario solo vea sus propios productos.
3.  **`comparisons`**: Funciona como una carpeta. Permite agrupar diferentes productos bajo un nombre (ej: "Canasta Básica") para analizar sus precios.
4.  **`comparison_items`**: Tabla intermedia que vincula productos específicos a una comparación.
5.  **`favorites`**: Gestiona la relación de "me gusta" entre un usuario y un producto.

---

## 🔒 Seguridad y Buenas Prácticas

He implementado medidas de seguridad de nivel profesional:

-   **Prevención de SQL Injection**: Utilizamos **PDO con Prepared Statements**. Ningún dato del usuario se introduce directamente en una consulta SQL.
-   **Seguridad de Sesiones**: Cada página del panel (`usuariopanel/`) incluye `requireAuth()`, que verifica si hay una sesión válida. Si no, redirige automáticamente al login.
-   **Integridad de Datos**: Al borrar un producto, el sistema utiliza `ON DELETE CASCADE` para limpiar automáticamente favoritos y comparaciones relacionadas, evitando "basura" en la base de datos.
-   **Validación de Formularios**: Tanto en el cliente (HTML5) como en el servidor (PHP) se validan los datos antes de procesarlos.

---

## 🎨 Diseño y UX (User Experience)

El diseño está inspirado en interfaces modernas "Premium":

-   **Glassmorphism**: Uso de fondos semi-transparentes con `backdrop-filter: blur()`, lo que da una sensación de profundidad.
-   **Sistema de Color**: Paleta basada en HSL con acentos en púrpura (`#6c3ce0`) y verde esmeralda (`#00d4aa`).
-   **Micro-animaciones**:
    -   **Count-up**: Los números del dashboard suben de 0 hasta su valor real al cargar.
    -   **Fade-in**: Las tarjetas aparecen suavemente al entrar a la página.
    -   **Ripple Effect**: Los botones reaccionan visualmente al hacer clic.
-   **Responsive Design**: El sidebar se oculta en móviles y se convierte en un menú lateral deslizable mediante el botón "hamburguesa".

---

## 💡 Cómo funciona el "Comparador"

Esta es la función más avanzada. Cuando entras en una comparación:
1. El sistema recupera todos los productos asignados.
2. Ordena los productos por precio de menor a mayor (`ORDER BY precio ASC`).
3. Compara el primer producto (el más barato) contra los demás para mostrar la **diferencia exacta** (ej: "+$1.200").
4. Calcula el **Ahorro Potencial**, que es la resta entre el producto más caro y el más barato del grupo.

---

## 🔑 Acceso Rápido para Pruebas

Si quieres probarlo ahora mismo, ya he creado un usuario administrador:

-   **URL**: [http://localhost/MARKET/src/auth/login.php](http://localhost/MARKET/src/auth/login.php)
-   **Usuario**: `admin@market.com`
-   **Contraseña**: `admin123`

---
> [!TIP]
> **Expandibilidad**: El código está comentado y estructurado para que puedas añadir fácilmente un sistema de carga de imágenes reales para los productos o exportación de reportes a PDF.

¡El proyecto está listo para ser presentado! 🚀
