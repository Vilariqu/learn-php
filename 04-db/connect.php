<?php
CONST DB_HOST = "127.0.0.1";
CONST DB_DATABASE = "shop";
CONST DB_USER = "root";
CONST DB_PASSWORD = "";
CONST DB_CHARSET = "utf8mb4";

$options = [
  PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
  PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
  PDO::ATTR_EMULATE_PREPARES => false,
];

$dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_DATABASE . ";charset=" . DB_CHARSET;

$pdo = new PDO($dsn, DB_USER, DB_PASSWORD, $options);
