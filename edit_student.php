<?php
require_once 'config.php';require_admin();$id=(int)($_GET['id']??0);$s=$pdo->prepare('SELECT * FROM students WHERE id=?');$s->execute([$id]);$st=$s->fetch();if(!$st)exit('Student not found.');$error='';
if($_SERVER['REQUEST_METHOD']==='POST'){$v=[trim($_POST['roll_no']??''),trim($_POST['name']??''),trim($_POST['email']??''),trim($_POST['course']??''),trim($_POST['semester']??'')];
 if(in_array('', $v,true)||!filter_var($v[2],FILTER_VALIDATE_EMAIL))$error='Complete all fields and enter a valid email.';
 else{try{$s=$pdo->prepare('UPDATE students SET roll_no=?,name=?,email=?,course=?,semester=? WHERE id=?');$s->execute([...$v,$id]);header('Location: index.php');exit;}catch(PDOException $ex){$error='Roll number already exists.';}}}
$pageTitle='Edit Student';require 'header.php';?>
<div class="form"><h1>Edit Student</h1><?php if($error):?><p class="error"><?=e($error)?></p><?php endif;?>
<form method="post" class="stack"><label>Roll number<input name="roll_no" value="<?=e($st['roll_no'])?>" required></label><label>Name<input name="name" value="<?=e($st['name'])?>" required></label><label>Email<input type="email" name="email" value="<?=e($st['email'])?>" required></label><label>Course<input name="course" value="<?=e($st['course'])?>" required></label><label>Semester<input name="semester" value="<?=e($st['semester'])?>" required></label><button>Update Student</button></form></div>
<?php require 'footer.php';?>
