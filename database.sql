-- =============================================
-- Market Comparison - Database Setup
-- =============================================

CREATE DATABASE IF NOT EXISTS market_comparison
CHARACTER SET utf8mb4
COLLATE utf8mb4_unicode_ci;

USE market_comparison;

-- =============================================
-- Tabla de Usuarios
-- =============================================
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    avatar VARCHAR(255) DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- =============================================
-- Tabla de Productos
-- =============================================
CREATE TABLE IF NOT EXISTS products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    nombre VARCHAR(200) NOT NULL,
    descripcion TEXT,
    precio DECIMAL(12,2) NOT NULL,
    tienda VARCHAR(150) NOT NULL,
    categoria VARCHAR(100) DEFAULT 'General',
    imagen VARCHAR(255) DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- =============================================
-- Tabla de Comparaciones
-- =============================================
CREATE TABLE IF NOT EXISTS comparisons (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    nombre VARCHAR(200) NOT NULL,
    descripcion TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- =============================================
-- Tabla de items de comparación (productos en una comparación)
-- =============================================
CREATE TABLE IF NOT EXISTS comparison_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    comparison_id INT NOT NULL,
    product_id INT NOT NULL,
    FOREIGN KEY (comparison_id) REFERENCES comparisons(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- =============================================
-- Tabla de Favoritos
-- =============================================
CREATE TABLE IF NOT EXISTS favorites (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    product_id INT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE,
    UNIQUE KEY unique_favorite (user_id, product_id)
) ENGINE=InnoDB;

-- =============================================
-- Datos Semilla (Seed Data)
-- =============================================

-- Usuario de prueba (contraseña: admin123)
INSERT INTO users (nombre, email, password) VALUES
('Admin', 'admin@market.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi');

-- Productos de muestra
INSERT INTO products (user_id, nombre, descripcion, precio, tienda, categoria) VALUES
(1, 'Leche Colanta 1L', 'Leche entera pasteurizada Colanta 1 litro', 3589.00, 'Éxito', 'Lácteos'),
(1, 'Leche Colanta 1L', 'Leche entera pasteurizada Colanta 1 litro', 5800.00, 'Jumbo', 'Lácteos'),
(1, 'Arroz Diana 1Kg', 'Arroz blanco Diana por 1 kilogramo', 4450.00, 'Olímpica', 'Granos'),
(1, 'Aceite Girasol 1L', 'Aceite de girasol premium 1 litro', 8900.00, 'Éxito', 'Aceites'),
(1, 'Café Sello Rojo 500g', 'Café molido Sello Rojo por 500 gramos', 12500.00, 'D1', 'Bebidas'),
(1, 'Pan Bimbo Blanco', 'Pan tajado blanco Bimbo grande', 6200.00, 'Ara', 'Panadería'),
(1, 'Huevos x30', 'Cubeta de 30 huevos rojos AA', 18900.00, 'Éxito', 'Huevos'),
(1, 'Pasta Doria 500g', 'Pasta tipo espagueti Doria 500g', 3100.00, 'Olímpica', 'Granos'),
(1, 'Azúcar Manuelita 1Kg', 'Azúcar blanca Manuelita por kilo', 3800.00, 'Jumbo', 'Endulzantes'),
(1, 'Jabón Rey 850g', 'Jabón en barra Rey 850 gramos', 4200.00, 'D1', 'Aseo'),
(1, 'Chocolate Corona', 'Chocolate de mesa Corona pastillas', 7600.00, 'Ara', 'Bebidas'),
(1, 'Mantequilla Colanta 250g', 'Mantequilla con sal Colanta 250g', 5400.00, 'Éxito', 'Lácteos'),
(1, 'Frijol Rojo 500g', 'Frijol rojo tipo Cargamanto 500g', 4800.00, 'Olímpica', 'Granos'),
(1, 'Salchicha Ranchera', 'Salchicha Ranchera paquete x5', 6700.00, 'Jumbo', 'Carnes'),
(1, 'Atún Van Camps', 'Atún en lata Van Camps en aceite 160g', 5200.00, 'D1', 'Enlatados');

-- Comparaciones de muestra
INSERT INTO comparisons (user_id, nombre, descripcion) VALUES
(1, 'Leche más barata', 'Comparación de precios de leche entera en diferentes tiendas'),
(1, 'Canasta básica Abril', 'Comparación general de productos básicos'),
(1, 'Granos y cereales', 'Mejores precios en arroz, frijol y pasta'),
(1, 'Lácteos completos', 'Comparación de todos los lácteos disponibles'),
(1, 'Productos D1 vs Éxito', 'Comparativa entre tiendas D1 y Éxito'),
(1, 'Aseo del hogar', 'Productos de aseo y limpieza'),
(1, 'Bebidas calientes', 'Café y chocolate de mesa'),
(1, 'Mejores ofertas semana', 'Ofertas especiales de la semana');

-- Items de comparaciones
INSERT INTO comparison_items (comparison_id, product_id) VALUES
(1, 1), (1, 2),
(2, 1), (2, 3), (2, 5),
(3, 3), (3, 8), (3, 13);

-- Favoritos de muestra
INSERT INTO favorites (user_id, product_id) VALUES
(1, 1), (1, 3), (1, 5), (1, 8), (1, 11);
