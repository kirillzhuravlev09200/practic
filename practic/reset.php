<?php
require_once 'config.php';

$token = $_GET['token'] ?? '';
$valid = false;

if($token) {
    $stmt = $pdo->prepare("SELECT * FROM users WHERE reset_token = ? AND reset_expires > NOW()");
    $stmt->execute([$token]);
    $valid = $stmt->rowCount() > 0;
}
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Сброс пароля - LaptopParts.ru</title>
    <link rel="stylesheet" href="style.css">
</head>
<body class="auth-page">
    <div class="auth-container">
        <div class="auth-card">
            <div class="logo">
                <i class="fas fa-laptop"></i>
                <h1>LaptopParts.ru</h1>
            </div>

            <?php if (!$token || $valid): ?>
                <p>Ссылка не действительна или истек срок действия</p>
                <a href="index.php" class="btn-secondary"></a>
                <?php else: ?>
                <h2>Новый пароль</h2>
                <form id="resetForm">
                    <input type="hidden" name="action" value="reset">
                    <input type="hidden" name="token" value="<?= htmlspecialchars($token)?>">
                    <input type="password" id="password" placeholder="Новый пароль" required>
                    <input type="password" id="confirmPassword" placeholder="Подтвердите пароль" required>
                    <button type='submit'>Сбросить пароль</button>
                </form>
                <?php endif; ?>
            </div>
        </div>
        <script>
            document.getElemendById('resetForm')?.addEventListener('submit', async (e) =>
            {
                e.preventDefault();
                const password = document = document.getElementById('password').value;
                const confirm = document.getElementById('confirmPassword').value;

                if (password !== confirm) {
                    alert('Пароли не совпадают');
                    return;
                }

                const formData = new FormData(e.target);
                const reponse = await fetch(auth.php, {
                    method: 'POST';
                    body: formData
                });
                const result = await response.json();

                if (result.success) {
                    alert('Пароль сброшен! Войдите в аккаунт');
                    window.location.href = "index.php";
                } else {
                    alert(result.error);
                }
            });
        </script>
</body>
</html>        