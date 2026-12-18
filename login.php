<?php
require_once 'config.php'; $error='';
if($_SERVER['REQUEST_METHOD']==='POST'){
 $s=$pdo->prepare('SELECT * FROM admins WHERE email=?');$s->execute([trim($_POST['email']??'')]);$a=$s->fetch();
 if($a&&password_verify($_POST['password']??'',$a['password'])){session_regenerate_id(true);$_SESSION['admin_id']=$a['id'];$_SESSION['admin_name']=$a['name'];header('Location: index.php');exit;}
 $error='Invalid email or password.';
}
$pageTitle='Admin Login';require 'header.php';?>
<div class="form"><h1>Admin Login</h1><?php if($error):?><p class="error"><?=e($error)?></p><?php endif;?>
<form method="post" class="stack"><label>Email<input type="email" name="email" required></label><label>Password<input type="password" name="password" required></label><button>Login</button></form>
<p class="hint">First setup? Run setup_admin.php once as described in README.txt.</p></div><?php require 'footer.php';?>
