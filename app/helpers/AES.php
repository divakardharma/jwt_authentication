<?php
class AES {

    private static $cipher = 'AES-256-CBC';

    public static function encrypt($data, $key) {

        $iv = random_bytes(16);

        $encrypted = openssl_encrypt(
            $data,
            self::$cipher,
            $key,
            OPENSSL_RAW_DATA,
            $iv
        );

        return base64_encode($iv . $encrypted);
    }

    public static function decrypt($data, $key) {

        $decoded = base64_decode($data);

        $iv = substr($decoded, 0, 16);
        $encrypted = substr($decoded, 16);

        return openssl_decrypt(
            $encrypted,
            self::$cipher,
            $key,
            OPENSSL_RAW_DATA,
            $iv
        );
    }
}