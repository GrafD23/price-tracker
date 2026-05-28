<?php
class Mailer {
    private static string $from    = "noreply@test.local";
    private static string $appName = "Price Tracker";

    public static function sendMail(string $email, string $subject, string $body): bool {
        return self::send($email, $subject, $body);
    }
    
    private static function send(string $email, string $subject, string $body): bool {
        $headers  = "From: " . self::$from . "\r\n";
        $headers .= "Content-Type: text/html; charset=UTF-8\r\n";
        $headers .= "MIME-Version: 1.0\r\n";

        return mail($email, $subject, $body, $headers);
    }
}
?>