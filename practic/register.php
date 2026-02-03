<?php
session_start();
require_once 'config.php';

$currentUser = getCurrentUser($pdo);

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $password_confirm = $_POST['password_confirm'];
    
    // Валидация
    if (empty($name) || empty($email) || empty($password)) {
        $error = 'Заполните все поля';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Неверный формат email';
    } elseif (strlen($password) < 6) {
        $error = 'Пароль должен содержать минимум 6 символов';
    } elseif ($password !== $password_confirm) {
        $error = 'Пароли не совпадают';
    } else {
        // Проверка на существующего пользователя
        $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->execute([$email]);
        if ($stmt->fetch()) {
            $error = 'Пользователь с таким email уже существует';
        } else {
            // Регистрация
            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("INSERT INTO users (name, email, password) VALUES (?, ?, ?)");
            if ($stmt->execute([$name, $email, $hashedPassword])) {
                $success = 'Регистрация успешна! Теперь можно войти в аккаунт.';
                $_SESSION['register_success'] = true;
            } else {
                $error = 'Ошибка при регистрации. Попробуйте позже.';
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Регистрация • LaptopParts.ru</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        <?php include 'style.css'; ?>
        
        /* ⭐ СТИЛИ ДЛЯ СТРАНИЦЫ РЕГИСТРАЦИИ */
        :root {
            --primary-gradient: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            --success-gradient: linear-gradient(135deg, #48bb78, #38a169);
            --error-gradient: linear-gradient(135deg, #f56565, #e53e3e);
            --glass-bg: rgba(255, 255, 255, 0.25);
            --glass-border: rgba(255, 255, 255, 0.18);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body.auth-page {
            min-height: 100vh;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 50%, #f093fb 100%);
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
            position: relative;
            overflow: hidden;
        }

        body.auth-page::before {
            content: '';
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: 
                radial-gradient(circle at 20% 80%, rgba(120,119,198,0.3) 0%, transparent 50%),
                radial-gradient(circle at 80% 20%, rgba(255,119,198,0.3) 0%, transparent 50%),
                radial-gradient(circle at 40% 40%, rgba(120,219,255,0.2) 0%, transparent 50%);
            animation: gradientShift 15s ease infinite;
            z-index: -1;
        }

        @keyframes gradientShift {
            0%, 100% { opacity: 1; }
            50% { opacity: 0.8; }
        }

        .auth-container {
            width: 100%;
            max-width: 480px;
            animation: slideUp 0.8s cubic-bezier(0.25, 0.46, 0.45, 0.94);
        }

        @keyframes slideUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .header {
            background: rgba(255,255,255,0.1);
            backdrop-filter: blur(20px);
            border-bottom: 1px solid var(--glass-border);
            box-shadow: 0 8px 32px rgba(0,0,0,0.1);
        }

        .auth-card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(20px);
            border-radius: 24px;
            padding: 3rem 2.5rem;
            box-shadow: 
                0 25px 45px rgba(0,0,0,0.1),
                0 0 0 1px rgba(255,255,255,0.2);
            border: 1px solid var(--glass-border);
            position: relative;
            overflow: hidden;
            transition: all 0.4s cubic-bezier(0.25, 0.46, 0.45, 0.94);
        }

        .auth-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 5px;
            background: var(--primary-gradient);
        }

        .auth-card:hover {
            transform: translateY(-5px);
            box-shadow: 
                0 35px 65px rgba(0,0,0,0.15),
                0 0 0 1px rgba(255,255,255,0.3);
        }

        .logo {
            text-align: center;
            margin-bottom: 2rem;
        }

        .logo i {
            font-size: 3.5rem;
            background: var(--primary-gradient);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            display: block;
            margin-bottom: 0.5rem;
        }

        .logo span {
            font-size: 1.8rem;
            font-weight: 800;
            background: var(--primary-gradient);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            letter-spacing: -0.5px;
        }

        .auth-card h2 {
            text-align: center;
            font-size: 1.9rem;
            font-weight: 700;
            color: #2d3748;
            margin-bottom: 2rem;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.75rem;
        }

        .auth-card h2 i {
            color: #667eea;
        }

        .error-message {
            background: var(--error-gradient);
            color: white;
            padding: 1rem 1.5rem;
            border-radius: 12px;
            margin-bottom: 1.5rem;
            display: flex;
            align-items: center;
            gap: 0.75rem;
            font-weight: 500;
            animation: shake 0.5s ease-in-out;
        }

        .success-message.small {
            background: var(--success-gradient);
            color: white;
            padding: 1rem 1.5rem;
            border-radius: 12px;
            margin-bottom: 1.5rem;
            display: flex;
            align-items: center;
            gap: 0.75rem;
            font-weight: 500;
        }

        @keyframes shake {
            0%, 100% { transform: translateX(0); }
            25% { transform: translateX(-5px); }
            75% { transform: translateX(5px); }
        }

        .input-group {
            position: relative;
            margin-bottom: 1.5rem;
        }

        .input-group input {
            width: 100%;
            padding: 1.25rem 1.5rem 1.25rem 3rem;
            border: 2px solid #e2e8f0;
            border-radius: 16px;
            font-size: 1rem;
            background: rgba(255,255,255,0.8);
            backdrop-filter: blur(10px);
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            font-family: inherit;
        }

        .input-group input:focus {
            outline: none;
            border-color: #667eea;
            box-shadow: 0 0 0 4px rgba(102, 126, 234, 0.1);
            background: white;
            transform: translateY(-2px);
        }

        .input-group i {
            position: absolute;
            left: 1.25rem;
            top: 50%;
            transform: translateY(-50%);
            color: #a0aec0;
            font-size: 1.1rem;
            z-index: 1;
            transition: color 0.3s;
        }

        .input-group:focus-within i {
            color: #667eea;
        }

        .password-strength {
            margin-top: 0.5rem;
            height: 4px;
            border-radius: 2px;
            background: #e2e8f0;
            overflow: hidden;
            transition: all 0.3s;
        }

        .password-strength span {
            display: block;
            height: 100%;
            transition: all 0.3s;
        }

        .strength-weak span { background: #f56565; width: 33%; }
        .strength-medium span { background: #ed8936; width: 66%; }
        .strength-strong span { background: #48bb78; width: 100%; }

        .auth-btn {
            width: 100%;
            padding: 1.25rem;
            border: none;
            border-radius: 16px;
            font-size: 1.1rem;
            font-weight: 700;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.75rem;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            font-family: inherit;
            margin-bottom: 1.5rem;
            position: relative;
            overflow: hidden;
        }

        .auth-btn.primary {
            background: var(--primary-gradient);
            color: white;
            box-shadow: 0 10px 30px rgba(102, 126, 234, 0.4);
        }

        .auth-btn.primary:hover {
            transform: translateY(-3px);
            box-shadow: 0 20px 40px rgba(102, 126, 234, 0.5);
        }

        .auth-links {
            text-align: center;
            margin-bottom: 1.5rem;
        }

        .auth-links a {
            color: #667eea;
            text-decoration: none;
            font-weight: 500;
            margin: 0 1rem;
            transition: all 0.3s;
            position: relative;
        }

        .auth-links a:hover {
            color: #764ba2;
            text-shadow: 0 0 10px rgba(102, 126, 234, 0.5);
        }

        .demo-info {
            background: rgba(102, 126, 234, 0.1);
            border: 1px solid rgba(102, 126, 234, 0.2);
            border-radius: 12px;
            padding: 1rem;
            text-align: center;
        }

        .demo-info p {
            font-size: 0.9rem;
            color: #4a5568;
            margin: 0;
            font-weight: 500;
        }

        @media (max-width: 480px) {
            .auth-container {
                padding: 0 10px;
                max-width: 100%;
            }
            
            .auth-card {
                padding: 2rem 1.5rem;
                margin: 0 10px;
            }
            
            .logo span {
                font-size: 1.6rem;
            }
            
            .logo i {
                font-size: 3rem;
            }
        }
    </style>
</head>

<body class="auth-page">
    
                </div>
            </div>
        </div>
    </header>

    <!-- Auth Form -->
    <div class="auth-container">
        <div class="auth-card register-card">
            <div class="logo">
                <i class="fas fa-user-plus"></i>
                <span>LaptopParts.ru</span>
            </div>
            
            <?php if ($success): ?>
            <div class="success-message small">
                <i class="fas fa-check-circle"></i> <?= htmlspecialchars($success) ?>
            </div>
            <?php endif; ?>
            
            <?php if ($error): ?>
            <div class="error-message">
                <i class="fas fa-exclamation-triangle"></i> <?= htmlspecialchars($error) ?>
            </div>
            <?php endif; ?>
            
            <h2><i class="fas fa-user-plus"></i> Создать аккаунт</h2>
            
            <form method="POST" id="registerForm">
                <div class="input-group">
                    <input type="text" name="name" placeholder="Имя и фамилия" required autocomplete="name">
                    <i class="fas fa-user"></i>
                </div>
                
                <div class="input-group">
                    <input type="email" name="email" placeholder="Email адрес" required autocomplete="email">
                    <i class="fas fa-envelope"></i>
                </div>
                
                <div class="input-group">
                    <input type="password" name="password" id="password" placeholder="Пароль (мин. 6 символов)" required autocomplete="new-password" minlength="6">
                    <i class="fas fa-lock"></i>
                    <div class="password-strength" id="passwordStrength">
                        <span></span>
                    </div>
                </div>
                
                <div class="input-group">
                    <input type="password" name="password_confirm" placeholder="Подтвердите пароль" required autocomplete="new-password">
                    <i class="fas fa-lock"></i>
                </div>
                
                <button type="submit" class="auth-btn primary">
                    <i class="fas fa-user-plus"></i>
                    Зарегистрироваться
                </button>
            </form>
            
            <div class="auth-links">
                <a href="login.php">Уже есть аккаунт? Войти</a>
            </div>
        </div>
    </div>

    <script>
        // Индикатор силы пароля
        document.getElementById('password').addEventListener('input', function() {
            const strength = document.getElementById('passwordStrength');
            const value = this.value;
            const length = value.length;
            
            strength.className = 'password-strength';
            if (length < 6) {
                strength.classList.add('strength-weak');
            } else if (length < 10) {
                strength.classList.add('strength-medium');
            } else {
                strength.classList.add('strength-strong');
            }
        });
    </script>
</body>
</html>
