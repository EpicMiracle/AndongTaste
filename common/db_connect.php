<?php
// common/db_connect.php

$host = 'localhost';
$db   = 'andong_taste';
$user = 'root';
$pass = ''; // XAMPP 기본 설정은 비밀번호 없음
$charset = 'utf8mb4';

// DSN (Data Source Name) 설정
$dsn = "mysql:host=$host;dbname=$db;charset=$charset";

$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
];

try {
     $pdo = new PDO($dsn, $user, $pass, $options);
} catch (\PDOException $e) {
     throw new \PDOException($e->getMessage(), (int)$e->getCode());
}
?>
