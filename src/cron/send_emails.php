<?php
require_once __DIR__.'/../classes/dbconf.php';
require_once __DIR__.'/../classes/mailer.php';

$lockFile = __DIR__.'/../tmp/send_emails.lock';
if (file_exists($lockFile)) {
    $timeold = (int)file_get_contents($lockFile);
    $checkperiod = 60*5;
    
    if ((time()-$timeold)>$checkperiod)
    {
        unlink($lockFile); 
    }
    else {
        exit;
    }
}

file_put_contents($lockFile, time());


$db = DB::getConnection();

$result = $db->query("SELECT id,email,userID,advertID,tekst,title FROM email_lists WHERE sended_at IS NULL");
if ($result->num_rows === 0) {
    unlink($lockFile);
    exit;
}
while ($row = $result->fetch_assoc())
{
    if ($row['email'])
    {
        $sent = Mailer::sendMail($row['email'],$row['title'],$row['tekst']);
        if ($sent) {   
            $db->query("UPDATE email_lists SET sended_at = NOW() WHERE id = {$row['id']}");
        }
    }
}

unlink($lockFile);
?>
