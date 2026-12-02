<?php
require __DIR__.'/config.php';
$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $name=trim($_POST['name']??''); $email=trim($_POST['email']??''); $password=$_POST['password']??'';
    if ($name && filter_var($email,FILTER_VALIDATE_EMAIL) && strlen($password)>=10) {
        if ((int)db()->query('SELECT COUNT(*) FROM users')->fetchColumn()===0) {
            $s=db()->prepare('INSERT INTO users(name,email,password_hash,role) VALUES(?,?,?,?)');
            $s->execute([$name,$email,password_hash($password,PASSWORD_DEFAULT),'admin']);
            $message='Admin created. Delete setup.php now, then sign in.';
        } else $message='An administrator already exists. Delete setup.php.';
    } else $message='Enter a name, valid email, and password of at least 10 characters.';
}
?><!doctype html><html lang="en"><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>VS_Team Setup</title><link rel="stylesheet" href="style.css"><body class="auth"><form class="auth-card" method="post"><div class="brand-mark">VS</div><h1>VS_Team CMS</h1><p class="muted">Create the first administrator</p><?php if($message):?><p class="notice"><?=e($message)?></p><?php endif;?><input type="hidden" name="csrf" value="<?=e(csrf_token())?>"><label>Name</label><input name="name" required><label>Email</label><input type="email" name="email" required><label>Password (10+ characters)</label><input type="password" name="password" minlength="10" required><button class="primary">Create admin</button></form></body></html>
