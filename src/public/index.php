<?php
session_start();

require_once __DIR__ . '/../config/bootstrap.php';

$caminho = trim(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH), '/');

if ($caminho == "") {
    if (!isset($_SESSION['user'])) {
        header('Location: /login');
    } else {
        header('Location: /dashboard');
    }
    exit;
}

$arquivo = __DIR__ . "/../pages/$caminho.php";

if (file_exists($arquivo)) {
    require $arquivo;
} else {
    http_response_code(404);
    require __DIR__ . "/../pages/404.php";
    exit;
}