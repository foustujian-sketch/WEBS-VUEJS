<?php

class Database
{
    public static function connect()
    {
        // Detect environment: localhost or production
        $http_host = $_SERVER['HTTP_HOST'] ?? 'localhost';
        $is_localhost = strpos($http_host, 'localhost') !== false || 
                        strpos($http_host, '127.0.0.1') !== false ||
                        strpos($http_host, '.test') !== false ||  // Laragon default TLD
                        strpos($http_host, '.local') !== false;   // Local domains

        if ($is_localhost) {
            // Local development credentials
            $host = "localhost";
            $user = "root";
            $pass = "";  // Laragon default (empty password)
            $db   = "db_salma_shofa";
        } else {
            // Production (InfinityFree) credentials
            $host = "sql103.infinityfree.com";
            $user = "if0_41565961";
            $pass = "wghUV3CsQaw";
            $db   = "if0_41565961_db_shalma_shofa";
        }

        $connection = mysqli_connect($host, $user, $pass, $db);
        mysqli_set_charset($connection, "utf8mb4");

        if (!$connection) {
            die("Koneksi Database Gagal: " . mysqli_connect_error());
        }

        return $connection;
    }
}
