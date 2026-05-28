<?php
require_once __DIR__ . '/classes/dbconf.php';

$token = trim($_GET['token'] ?? '');

if (empty($token)) {
    $message = ['type' => 'error', 'text' => 'Невірне посилання підтвердження.'];
} else {
    $db = DB::getConnection();
    $token = $db->real_escape_string($token);
    
    $result = $db->query("SELECT id, verified FROM users WHERE hash_verify = '$token'");
    $user = $result->fetch_assoc();

    if (!$user) {
        $message = ['type' => 'error', 'text' => 'Посилання недійсне або вже використане.'];
    } elseif ($user['verified']) {
        $message = ['type' => 'info', 'text' => 'Ваш email вже підтверджений.'];
    } else {
        $userId = $user['id'];
       
        $db->query("UPDATE users SET verified = 1, verified_at = NOW(), hash_verify = NULL WHERE id = $userId");

        $message = ['type' => 'success', 'text' => 'Email підтверджено! Ви підписані на зміну ціни.'];      
    }
}
?>
<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <title>Підтвердження email</title>
    <link rel="stylesheet" href="/assets/css/style.css">
</head>
<body>
    <div class="box">
        <div class="verifymessage <?= $message['type'] ?>">
            <?= $message['text'] ?>
        </div>
        <a href="/">Повернутись на головну</a>
    </div>
</body>
</html>