<?php
/**
 * Market Comparison - Registro de usuario
 */
session_start();

if (isset($_SESSION['user_id'])) {
    header('Location: ../usuariopanel/index.php');
    exit;
}

require_once __DIR__ . '/../config/database.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = trim($_POST['nombre'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm = $_POST['confirm_password'] ?? '';

    if (empty($nombre) || empty($email) || empty($password) || empty($confirm)) {
        $error = 'Por favor completa todos los campos.';
    } elseif (strlen($password) < 6) {
        $error = 'La contraseña debe tener al menos 6 caracteres.';
    } elseif ($password !== $confirm) {
        $error = 'Las contraseñas no coinciden.';
    } else {
        $pdo = getDBConnection();
        
        // Verificar si el email ya existe
        $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->execute([$email]);
        
        if ($stmt->fetch()) {
            $error = 'Este correo electrónico ya está registrado.';
        } else {
            $hashed = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("INSERT INTO users (nombre, email, password) VALUES (?, ?, ?)");
            $stmt->execute([$nombre, $email, $hashed]);
            
            header('Location: login.php?registered=1');
            exit;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Crear cuenta en Market Comparison">
    <title>Registro - Market Comparison</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        *, *::before, *::after {
            margin: 0; padding: 0; box-sizing: border-box;
        }

        body {
            font-family: 'Inter', sans-serif;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(135deg, #0a0a1a 0%, #1a1a3e 40%, #0d0d2b 100%);
            overflow: hidden;
            position: relative;
        }

        body::before, body::after {
            content: '';
            position: absolute;
            border-radius: 50%;
            filter: blur(80px);
            opacity: 0.3;
            animation: float 8s ease-in-out infinite;
        }

        body::before {
            width: 400px; height: 400px;
            background: #6c3ce0;
            top: -100px; left: -100px;
        }

        body::after {
            width: 350px; height: 350px;
            background: #00d4aa;
            bottom: -80px; right: -80px;
            animation-delay: 4s;
        }

        @keyframes float {
            0%, 100% { transform: translate(0, 0) scale(1); }
            50% { transform: translate(30px, -30px) scale(1.1); }
        }

        .register-container {
            position: relative; z-index: 10;
            width: 100%; max-width: 440px; padding: 20px;
        }

        .register-card {
            background: rgba(22, 22, 50, 0.85);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(108, 60, 224, 0.2);
            border-radius: 24px;
            padding: 40px;
            box-shadow: 0 25px 60px rgba(0, 0, 0, 0.5);
            animation: slideUp 0.6s ease-out;
        }

        @keyframes slideUp {
            from { opacity: 0; transform: translateY(30px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .register-header {
            text-align: center; margin-bottom: 30px;
        }

        .register-header .brand-icon {
            width: 48px; height: 48px;
            background: linear-gradient(135deg, #6c3ce0, #00d4aa);
            border-radius: 14px;
            display: inline-flex; align-items: center; justify-content: center;
            font-size: 22px; color: #fff; margin-bottom: 12px;
        }

        .register-header h1 {
            color: #00d4aa; font-size: 22px; font-weight: 700;
        }

        .register-header p {
            color: rgba(255, 255, 255, 0.5); font-size: 14px; margin-top: 6px;
        }

        .form-group {
            margin-bottom: 18px;
        }

        .form-group label {
            display: block; color: rgba(255,255,255,0.7);
            font-size: 13px; font-weight: 500; margin-bottom: 8px;
        }

        .input-wrapper {
            position: relative;
        }

        .input-wrapper i {
            position: absolute; left: 16px; top: 50%;
            transform: translateY(-50%);
            color: rgba(255,255,255,0.3); font-size: 15px;
            transition: color 0.3s;
        }

        .input-wrapper input {
            width: 100%; padding: 14px 16px 14px 46px;
            background: rgba(255,255,255,0.06);
            border: 1px solid rgba(255,255,255,0.1);
            border-radius: 12px; color: #fff;
            font-family: 'Inter', sans-serif; font-size: 14px;
            transition: all 0.3s; outline: none;
        }

        .input-wrapper input:focus {
            border-color: #6c3ce0;
            background: rgba(108, 60, 224, 0.08);
            box-shadow: 0 0 0 3px rgba(108, 60, 224, 0.15);
        }

        .input-wrapper input::placeholder { color: rgba(255,255,255,0.25); }

        .btn-register {
            width: 100%; padding: 15px;
            background: linear-gradient(135deg, #6c3ce0, #8b5cf6);
            border: none; border-radius: 12px;
            color: #fff; font-family: 'Inter', sans-serif;
            font-size: 15px; font-weight: 600;
            cursor: pointer; transition: all 0.3s;
            margin-top: 8px; position: relative; overflow: hidden;
        }

        .btn-register:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(108, 60, 224, 0.4);
        }

        .register-footer {
            text-align: center; margin-top: 24px;
        }

        .register-footer p {
            color: rgba(255,255,255,0.5); font-size: 13px;
        }

        .register-footer a {
            color: #00d4aa; text-decoration: none; font-weight: 600;
            transition: color 0.3s;
        }

        .register-footer a:hover { color: #6c3ce0; }

        .alert-error {
            padding: 12px 16px; border-radius: 10px; font-size: 13px;
            margin-bottom: 20px; display: flex; align-items: center; gap: 10px;
            background: rgba(239, 68, 68, 0.15);
            border: 1px solid rgba(239, 68, 68, 0.3);
            color: #fca5a5;
        }
    </style>
</head>
<body>
    <div class="register-container">
        <div class="register-card">
            <div class="register-header">
                <div class="brand-icon"><i class="fas fa-chart-line"></i></div>
                <h1>Crear Cuenta</h1>
                <p>Únete a Market Comparison</p>
            </div>

            <?php if ($error): ?>
                <div class="alert-error">
                    <i class="fas fa-exclamation-circle"></i>
                    <?= htmlspecialchars($error) ?>
                </div>
            <?php endif; ?>

            <form method="POST" action="">
                <div class="form-group">
                    <label for="nombre">Nombre Completo</label>
                    <div class="input-wrapper">
                        <input type="text" id="nombre" name="nombre" placeholder="Tu nombre" required
                               value="<?= htmlspecialchars($_POST['nombre'] ?? '') ?>">
                        <i class="fas fa-user"></i>
                    </div>
                </div>

                <div class="form-group">
                    <label for="email">Correo Electrónico</label>
                    <div class="input-wrapper">
                        <input type="email" id="email" name="email" placeholder="tu@correo.com" required
                               value="<?= htmlspecialchars($_POST['email'] ?? '') ?>">
                        <i class="fas fa-envelope"></i>
                    </div>
                </div>

                <div class="form-group">
                    <label for="password">Contraseña</label>
                    <div class="input-wrapper">
                        <input type="password" id="password" name="password" placeholder="Mínimo 6 caracteres" required>
                        <i class="fas fa-lock"></i>
                    </div>
                </div>

                <div class="form-group">
                    <label for="confirm_password">Confirmar Contraseña</label>
                    <div class="input-wrapper">
                        <input type="password" id="confirm_password" name="confirm_password" placeholder="Repite tu contraseña" required>
                        <i class="fas fa-lock"></i>
                    </div>
                </div>

                <button type="submit" class="btn-register">Crear Cuenta</button>
            </form>

            <div class="register-footer">
                <p>¿Ya tienes cuenta? <a href="login.php">Inicia sesión</a></p>
            </div>
        </div>
    </div>
</body>
</html>
