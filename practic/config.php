<?php
$host = 'localhost';
$dbname = 'laptop_parts';
$username = 'root';
$password = '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    die("Ошибка подключения: " . $e->getMessage());
}

function getParts($pdo, $category = null, $search = null) {
    $sql = "SELECT * FROM parts WHERE 1=1";
    $params = [];
    
    if ($category) {
        $sql .= " AND category = ?";
        $params[] = $category;
    }
    if ($search) {
        $sql .= " AND name LIKE ?";
        $params[] = "%$search%";
    }
    
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function getCurrentUser($pdo) {
    $currentUser = null;

    $token = $_COOKIE['jwt_token'] ?? '';
    if (!$token) {
        return $currentUser;
    }

    $tokenParts = explode('-', $token);
    if (count($tokenParts) !== 3) {
        return $currentUser;
    }

    try {
        $payload = json_decode(base64_decode($tokenParts[1]), true);
        if ($payload && isset($payload['data'])) {
            $userData = $payload['data'];
            $stmt = $pdo->prepare("SELECT * FROM users WHERE id = ? AND email = ?");
            $stmt->execute([$userData['id'], $userData['email']]);
            $currentUser = $stmt->fetch();
        }
    } catch (Exception $e) {
        $currentUser = null;
    }

    return $currentUser;
}
?>