<?php
require __DIR__.'/includes/bootstrap.php';
$adminEmail = $config['admin_email'] ?? 'junior.lopes@yahoo.com';
$count = (int)$pdo->query("SELECT COUNT(*) FROM users WHERE role='admin'")->fetchColumn();
$error='';
if ($_SERVER['REQUEST_METHOD']==='POST' && $count===0) {
 check_csrf();
 $name=trim($_POST['name'] ?? ''); $email=strtolower(trim($_POST['email'] ?? '')); $pass=$_POST['password'] ?? '';
 if ($name==='' || !filter_var($email,FILTER_VALIDATE_EMAIL) || strlen($pass)<10) $error='Preencha nome, e-mail válido e senha com pelo menos 10 caracteres.';
 elseif ($email!==strtolower($adminEmail)) $error='Use o e-mail administrador configurado no config.php.';
 else { $s=$pdo->prepare("INSERT INTO users(name,email,password_hash,role) VALUES(?,?,?,'admin')"); $s->execute([$name,$email,password_hash($pass,PASSWORD_DEFAULT)]); go('login.php?setup=ok'); }
}
?><!doctype html><html lang="pt-br"><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Configurar Surf Suítes</title><link rel="stylesheet" href="assets/style.css"><body class="auth"><main class="auth-card"><h1>Configuração inicial</h1><?php if($count>0): ?><p>Já existe um administrador cadastrado. Por segurança, esta instalação está bloqueada.</p><?php else: ?><p>Crie o acesso inicial do administrador.</p><?php if($error): ?><p class="error"><?=e($error)?></p><?php endif; ?><form method="post"><input type="hidden" name="csrf" value="<?=e(csrf())?>"><label>Nome</label><input name="name" required><label>E-mail administrador</label><input type="email" name="email" value="<?=e($adminEmail)?>" required><label>Senha (mínimo 10 caracteres)</label><input type="password" name="password" minlength="10" required><button>Finalizar configuração</button></form><?php endif; ?></main></body></html>