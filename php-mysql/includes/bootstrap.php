<?php
declare(strict_types=1);
session_start();
$configFile = dirname(__DIR__) . '/config.php';
if (!file_exists($configFile)) { http_response_code(500); exit('Configure o arquivo php-mysql/config.php antes de usar.'); }
$config = require $configFile;
date_default_timezone_set($config['timezone'] ?? 'America/Sao_Paulo');
try {
  $pdo = new PDO(
    'mysql:host='.$config['db_host'].';dbname='.$config['db_name'].';charset=utf8mb4',
    $config['db_user'], $config['db_pass'],
    [PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION, PDO::ATTR_DEFAULT_FETCH_MODE=>PDO::FETCH_ASSOC, PDO::ATTR_EMULATE_PREPARES=>false]
  );
} catch (PDOException $e) { http_response_code(500); exit('Não foi possível conectar ao MySQL. Confira as configurações do banco.'); }
function e(?string $v): string { return htmlspecialchars($v ?? '', ENT_QUOTES, 'UTF-8'); }
function csrf(): string { if (empty($_SESSION['csrf'])) $_SESSION['csrf']=bin2hex(random_bytes(32)); return $_SESSION['csrf']; }
function check_csrf(): void { if (!hash_equals($_SESSION['csrf'] ?? '', $_POST['csrf'] ?? '')) { http_response_code(419); exit('Sessão expirada. Atualize a página.'); } }
function logged_in(): bool { return !empty($_SESSION['user_id']); }
function require_login(): void { if (!logged_in()) { header('Location: login.php'); exit; } }
function require_admin(): void { require_login(); if (($_SESSION['role'] ?? '') !== 'admin') { http_response_code(403); exit('Acesso restrito ao administrador.'); } }
function go(string $url): never { header('Location: '.$url); exit; }
