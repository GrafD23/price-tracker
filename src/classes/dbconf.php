<?php
class DB {
    private static ?mysqli $instance = null;

    public static function getConnection(): mysqli {
        if (self::$instance === null) {
            $host = getenv('DB_HOST') ?: 'db';
            $db   = getenv('DB_NAME') ?: 'mydb';
            $user = getenv('DB_USER') ?: 'user';
            $pass = getenv('DB_PASS') ?: 'password';

            self::$instance = new mysqli($host, $user, $pass, $db);

            if (self::$instance->connect_error) {
                die("connect error: " . self::$instance->connect_error);
            }

            self::$instance->set_charset('utf8');
        }

        return self::$instance;
    }
}
?>