<?php
require __DIR__.'/config.php'; $error='';
if($_SERVER['REQUEST_METHOD']==='POST'){
 verify_csrf(); $s=db()->prepare('SELECT * FROM users WHERE email=? LIMIT 1'); $s->execute([trim($_POST['email']??'')]); $u=$s->fetch();
 if($u && password_verify($_POST['password']??'',$u['password_hash'])){
  session_regenerate_id(true); $_SESSION['user_id']=$u['id']; $_SESSION['user_name']=$u['name']; $_SESSION['role']=$u['role']; header('Location: index.php'); exit;
 } $error='Email or password is incorrect.';
}
?><!doctype html><html lang="en"><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Login | VS_Team</title><link rel="stylesheet" href="style.css"><body class="auth"><form class="auth-card" method="post"><div class="brand-mark">VS</div><h1>Welcome back</h1><p class="muted">Sign in to VS_Team CMS</p><?php if($error):?><p class="error"><?=e($error)?></p><?php endif;?><input type="hidden" name="csrf" value="<?=e(csrf_token())?>"><label>Email</label><input type="email" name="email" required autocomplete="username"><label>Password</label><input type="password" name="password" required autocomplete="current-password"><button class="primary">Sign in</button></form></body></html>
