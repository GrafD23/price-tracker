<?php
header('Content-Type: application/json');
require_once __DIR__.'/classes/dbconf.php';

$data = json_decode(file_get_contents('php://input'), true);
$url = explode('?',$data['url'])[0] ?? '';
$email = $data['email'] ?? '';

$pattern = '/^https:\/\/www\.olx\.ua\/d\/(uk\/)?obyavlenie\/[a-zA-Z0-9\-]+\.html$/';

if (!preg_match($pattern, $url)) {
    echo json_encode(['type' => 'error', 'text' => 'Невірне посилання. Вставте посилання на оголошення з OLX.']);
    exit;
}

$db = DB::getConnection();

$email = $db->real_escape_string($email);
$url = $db->real_escape_string($url);

$result = $db->query("SELECT id FROM advert_list WHERE url = '$url'");
$advert_row = $result->fetch_assoc();
$advertId = $advert_row['id'] ?? 0;

$result = $db->query("SELECT U.id, U.verified, JSON_ARRAYAGG(UA.advertID) AS adverts FROM users AS U LEFT JOIN users_adverts AS UA ON UA.userID = U.id WHERE U.email = '$email' GROUP BY U.id");
$user_row = $result->fetch_assoc();
$userId = $user_row['id'] ?? 0;
$userVerified = $user_row['verified'] ?? 0;
$adverts = ($user_row && $user_row['adverts']) ? json_decode($user_row['adverts'],true) : [];

if (!$userId) {
    $hash_verify = bin2hex(random_bytes(32));
    $db->query("INSERT INTO users (email, hash_verify) VALUES ('$email', '$hash_verify')");
    $userId = $db->insert_id;
    
    $title = "Підтвердження email";
    $link  = "http://localhost:8080/verify.php?token=$hash_verify";
    $tekst = "Для підтвердження вашої адреси перейдіть за посиланням: $link";
    $db->query("INSERT INTO email_lists (email, userID, title, tekst) VALUES ('$email', '$userId', '$title', '$tekst')");
}

if (!$advertId) {
    $db->query("INSERT INTO advert_list (url) VALUES ('$url')");
    $advertId = $db->insert_id;
}

if (!in_array($advertId,$adverts)) {
    $db->query("INSERT INTO users_adverts (userID, advertID) VALUES ($userId, $advertId)");
} 

$_dop_text = 'Будемо сповіщати Вас про зміну ціни.';
if (!$userVerified)
{
    $_dop_text = 'Після підтвердження email будемо сповіщати Вас про зміну цін.';
}
echo json_encode(['type' => 'success', 'text' => 'Дякуємо за підписку! '.$_dop_text]);
?>