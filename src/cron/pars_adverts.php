<?php
require_once __DIR__.'/../classes/dbconf.php';

$lockFile = __DIR__.'/../tmp/pars_adverts.lock';

if (file_exists($lockFile)) {
    exit;
}
file_put_contents($lockFile, time());

$db = DB::getConnection();

$_USERS[1]='Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/126.0.0.0 Safari/537.36 OPR/112.0.0.0';
$_USERS[2]='Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/127.0.0.0 Safari/537.36';
$_USERS[3]='Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/126.0.0.0 Safari/537.36';
$_USERS[4]='Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/127.0.0.0 Safari/537.36 Edg/127.0.0.0';
$_USERS[5]='Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:129.0) Gecko/20100101 Firefox/129.0';	
$_USERS[6]='Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/128.0.0.0 Safari/537.36';
$_USERS[7]='Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/129.0.0.0 Safari/537.36';	
$_USERS[8]='Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Safari/537.36';	
$_USERS[9]='Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/131.0.0.0 Safari/537.36';	

$result = $db->query("SELECT AL.id, AL.url, AL.current_price, JSON_ARRAYAGG(UA.userID) AS users FROM advert_list AS AL LEFT JOIN users_adverts AS UA ON UA.advertID = AL.id GROUP BY AL.id");
if ($result->num_rows === 0) {
    unlink($lockFile);
    exit;
}
while ($row = $result->fetch_assoc())
{
    $advertID = $row['id'];
    
    $_rand_user = rand(1,9);
    $tmpfname = __DIR__.'/cookies.txt';

    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $row["url"]);	
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
    curl_setopt($ch, CURLOPT_CUSTOMREQUEST, 'GET');

    curl_setopt($ch, CURLOPT_HTTPHEADER, array(	'Content-type: text/html', 'User-Agent: '.$_USERS[$_rand_user],'content-type: application/x-www-form-urlencoded', 'Accept: text/html,application/xhtml+xml,application/xml;q=0.9,*/*;q=0.8', 'Accept-Language: uk-UA,uk;q=0.9,en-US;q=0.8,en;q=0.7','Connection: keep-alive'));
    curl_setopt($ch, CURLOPT_HEADER, 0);
    curl_setopt($ch, CURLOPT_POSTFIELDS, '');
    curl_setopt($ch, CURLOPT_POST, 0);

    curl_setopt($ch, CURLOPT_COOKIEJAR, $tmpfname);
    curl_setopt($ch, CURLOPT_COOKIEFILE, $tmpfname);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, 0);
    $html = curl_exec($ch);
    curl_close($ch);
    
    $doc = new DOMDocument();
    libxml_use_internal_errors(true);
    $doc->loadHTML('<?xml encoding="UTF-8">' . $html);

    $xpath = new DOMXPath($doc);

    $query = '//*[@data-testid="ad-price-container"]//h3';
    $entries = $xpath->query($query);

    if ($entries->length > 0) {
        $priceRaw = $entries->item(0)->nodeValue;
        $priceClean = (float)preg_replace('/[^\d]/', '', $priceRaw);
    }
    
    $title = '';
    
    $titleQuery = '//h4[@data-testid="offer_title" and contains(@class, "css-")]';
    $titleEntries = $xpath->query($titleQuery);
    if ($titleEntries->length > 0) {
        $title = trim($titleEntries->item(0)->nodeValue);
    }
    elseif (!$title)
    {
        $titleQuery = '//*[@data-cy="offer_title"]//h4';
        $titleEntries = $xpath->query($titleQuery); 
        if ($titleEntries->length > 0) {
            $title = trim($titleEntries->item(0)->nodeValue);
        } 
    }
    if ($priceClean>0 && $row['current_price']!=$priceClean)
    {
        $db->query("UPDATE advert_list SET current_price = $priceClean, last_checked_at = NOW() WHERE id = $advertID");
        $db->query("INSERT INTO advert_pars_log SET advertID = $advertID, price = $priceClean, checked_at = NOW()");
        
        $users = $row['users'] ? json_decode($row['users'],true) : [];
        
        if (count($users))
        {
            $subject = "Зміна ціни на оголошення - ".$title;
            $tekst = "
                <h2>Ціна змінилась!</h2>
                <p>У оголошення на яке ви підписані змінилась ціна:</p>
                <p>Стара ціна: {$row['current_price']} грн, Нова ціна: $priceClean грн</p>
                <br>
            ";
            
            foreach ($users as $userID)
            {
                $user_result = $db->query("SELECT email, verified FROM users WHERE id = '$userID'");
                $user_row = $user_result->fetch_assoc();
                if ($user_row['verified']==1)
                {
                    $email = $user_row['email'];
                    $db->query("INSERT INTO email_lists (email, userID, advertID, title, tekst) VALUES ('$email', '$userID', '$advertID', '$subject', '$tekst')");
                }
            }
        }
    }
}

unlink($lockFile);
?>
