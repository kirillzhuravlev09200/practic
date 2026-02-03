<?php
session_start();
header('Content-Type: application/json');
require_once 'config.php';
require_once 'jwt.php';

$input = json_decode(file_get_contents('php://input'), true);

if ($_POST['action'] ?? '' === 'register') {
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $name = trim($_POST['name']);

    $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
    $stmt->execute([$email]);

    if ($stmt->rowCount()) {
        http_response_code(400);
        echo json_encode(['error' => 'Email уже зарегистрирован']);
        exit;
    }

    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
    $stmt = $pdo->prepare("INSERT INTO users (email, password, name) VALUES (?, ?, ?)");

    if ($stmt->execute([$email, $hashedPassword, $name])) {
        $userId = $pdo->lastInsertId();
        $token = JWTAuth::generateToken(['id' => $userId, 'email' => $email, 'name' => $name]);

        setcookie('jwt_token', $token, time() + 86400, '/', '', true, true);
        echo json_encode(['success' => true, 'token' => $token]);
    }
}

if ($_POST['action'] ?? '' === 'login') {
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->excute([$email]);
    $user = $stmt->fetch();

    if ($user && password_verify($password, $user['password'])) {
        $token = JWTAuth::generateToken ([
            'id' => $user['id'],
            'email' => $user['email'],
            'name' => $user['name']
        ]);

        setcookie('jwt_token', $token, time() + 86400, '/', '', true, true);
        $_SESSION['user_id'] = $user['id'];

        echo json_encode ([
            'success' => true,
            'token' => $token,
            'user' => ['name'=> $user['name']]
        ]);
    } else {
        http_response_code(401);
        echo json_encode(['error' => 'Неверный email или пароль']);
    }
}

if ($_POST['action'] ?? '' === 'forgot') {
    $email = trim($_POST['email']);

    $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    if ($user) {
        $token = bin2hex(random_bytes(32));
        $expires = date ('Y-m-d H:i:s', time() + 3600);

        $stmt = $pdo->prepare("UPDATE users SET reset_token = ?, reset_expires = ? WHERE id = ?");
        $stmt->execute([$token, $expires, $user['id']]);

        $mailer = new Mailer();
        if ($mailer->sendResetPassword($email, $token, $user['name'])) {
            echo json_encode(['success' => true, 'message' => 'Письмо отправлено']);
        } else {
            echo json_encode(['error' => 'Ошибка отправки email']);
        }
    } else {
        echo json_encode(['success' => true, 'message' => 'Если email существует, письмо отправлено']);
    }
}

if ($_POST['action'] ?? '' === 'reset') {
    $token = $_POST['token'];
    $password = $_POST['password'];

    $stmt = $pdo->prepare("SELECT * FROM users WHERE reset_token = ? AND reset_expires > NOW()");
    $stmt->execute([token]);
    $user = $stmt->fetch();

    if ($user) {
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $pdo->prepare("UPDATE users SET password = ?, reset_token = NULL, resert_expires = NULL WHERE id = ?");

    if ($stmt->execute([$hashedPassword, $user['id']])) {
        echo json_encode(['success' => true]);
    }    
    } else {
        http_response_code(400);
        echo json_encode(['error' => 'Неверная или истекшая ссылка']);
    }
}
?>