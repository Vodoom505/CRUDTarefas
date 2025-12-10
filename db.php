<?php
$host = 'localhost';
$db   = 'eventcrud';
$user = 'root';
$pass = '';
$charset = 'utf8mb4';

$mysqli = new mysqli($host, $user, $pass, $db);
if ($mysqli->connect_errno) {
    die('Erro ao conectar ao MySQL: ' . $mysqli->connect_error);
}
$mysqli->set_charset($charset);
