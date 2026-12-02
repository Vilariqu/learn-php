<?php
const DB_USER = "root";
const DB_PASSWORD = "";
const DB_CHARSET = "utf8mb4";
const DB_HOST = "127.0.0.1";
const DB_DATABASE = "shop";

$dtn = "mysql:host=" . DB_HOST . ";dbname=" . DB_DATABASE . ';charset=' . DB_CHARSET;

$options = [
  PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
  PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
  PDO::ATTR_EMULATE_PREPARES => false,
];

$pdo = new PDO($dtn, DB_USER, DB_PASSWORD, $options);