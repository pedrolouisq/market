# 🛒 Market Comparison Dashboard

Market Comparison es una herramienta web elegante y funcional diseñada para gestionar y analizar precios de productos entre diferentes tiendas y supermercados. Su objetivo principal es ayudar a los usuarios a encontrar el mejor precio y calcular sus ahorros potenciales mediante comparativas inteligentes.

## ✨ Características Principales

* **Dashboard Interactivo:** Resumen visual en tiempo real de productos guardados, comparaciones creadas, favoritos y el total de ahorros logrados.
* **Gestión de Productos (CRUD):** Agrega, edita, busca y elimina productos, organizándolos por tienda y categoría.
* **Calculadora de Comparativas:** Agrupa múltiples productos similares (ej: Leche, Arroz) y deja que el sistema analice automáticamente la opción más económica, remarcando los mejores precios.
* **Favoritos sin Recargas (AJAX):** Añade o quita productos de tu lista de favoritos al instante desde cualquier vista.
* **Sistema de Sesiones Seguras:** Registro y autenticación robusta utilizando contraseñas encriptadas (bcrypt).
* **Perfil de Usuario:** Actualiza tu información personal y modifica tu contraseña de manera segura en cualquier momento.
* **Diseño Premium UI/UX:** Interfaz moderna en modo oscuro, con efectos de glassmorphism, micro-animaciones (CSS/JS) y diseño completamente adaptable a dispositivos móviles (Responsive Web Design).

## 🛠️ Tecnologías Empleadas

Este proyecto ha sido construido utilizando tecnologías base estándar (Vanilla), sin frameworks pesados, para asegurar máxima velocidad y control del código:

* **Frontend:** HTML5, CSS3, JavaScript puro.
* **Backend:** PHP 8.2+ 
* **Base de Datos:** MySQL / MariaDB (acceso mediante PDO para prevenir inyección SQL).
* **Iconografía:** FontAwesome.
* **Tipografía:** Google Fonts ('Inter').

## 🚀 Instalación y Despliegue en Local

### Requisitos Previos
* Servidor local con Apache y MySQL (ej: **XAMPP**, WAMP o similar).
* PHP versión 8.0 o superior.

### Pasos
1. **Clonar el repositorio:**
   Clona este proyecto en la carpeta raíz de tu servidor web (en XAMPP, `C:/xampp/htdocs/`):
   ```bash
   git clone https://github.com/pedrolouisq/market.git MARKET
   ```

2. **Configuración de la Base de Datos:**
   * Abre phpMyAdmin (`http://localhost/phpmyadmin/`).
   * Importa el archivo `database.sql` incluido en la raíz de este proyecto. Esto creará la estructura de tablas necesaria (`users`, `products`, `comparisons`, etc.) y añadirá datos de semilla para pruebas.

3. **Conexión a Base de Datos:**
   Si tu usuario o contraseña de MySQL es diferente del estándar de XAMPP (usuario `root`, sin contraseña), debes editar el archivo `src/config/database.php` y actualizar las constantes:
   ```php
   define('DB_USER', 'tu_usuario');
   define('DB_PASS', 'tu_contraseña');
   ```

4. **Acceso a la aplicación:**
   Abre tu navegador y entra a: `http://localhost/MARKET/src/auth/login.php`

### Credenciales de Prueba (Demo)
Si importaste los datos del archivo SQL, puedes iniciar sesión con:
- **Correo:** `admin@market.com`
- **Contraseña:** `admin123`

---

*Desarrollado para la optimización de compras y análisis financiero personal.*
