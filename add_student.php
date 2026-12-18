<?php
require_once 'config.php';require_admin();$error='';
if($_SERVER['REQUEST_METHOD']==='POST'){
 $v=[trim($_POST['roll_no']??''),trim($_POST['name']??''),trim($_POST['email']??''),trim($_POST['course']??''),trim($_POST['semester']??'')];
 if(in_array('', $v,true)||!filter_var($v[2],FILTER_VALIDATE_EMAIL))$error='Complete all fields and enter a valid email.';
 else{try{$s=$pdo->prepare('INSERT INTO students(roll_no,name,email,course,semester) VALUES(?,?,?,?,?)');$s->execute($v);header('Location: index.php');exit;}catch(PDOException $ex){$error='Roll number already exists.';}}
}
$pageTitle='Add Student';require 'header.php';?>
<div class="form"><h1>Add Student</h1><?php if($error):?><p class="error"><?=e($error)?></p><?php endif;?>
<form method="post" class="stack"><label>Roll number<input name="roll_no" required></label><label>Student name<input name="name" required></label><label>Email<input type="email" name="email" required></label><label>Course<input name="course" required></label><label>Semester<input name="semester" required placeholder="e.g. Semester 3"></label><button>Save Student</button></form></div>
<?php require 'footer.php';?>
