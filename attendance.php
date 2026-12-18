<?php
require_once 'config.php';require_admin();$message='';$error='';
if($_SERVER['REQUEST_METHOD']==='POST'){
 $date=$_POST['attendance_date']??date('Y-m-d');$sid=(int)($_POST['student_id']??0);$status=$_POST['status']??'Present';
 if(!in_array($status,['Present','Absent'],true))$error='Invalid attendance status.';
 else{$s=$pdo->prepare('INSERT INTO attendance(student_id,attendance_date,status) VALUES(?,?,?) ON DUPLICATE KEY UPDATE status=VALUES(status)');$s->execute([$sid,$date,$status]);$message='Attendance saved.';}
}
$students=$pdo->query('SELECT id,roll_no,name FROM students ORDER BY name')->fetchAll();
$rows=$pdo->query('SELECT a.*,s.roll_no,s.name FROM attendance a JOIN students s ON s.id=a.student_id ORDER BY attendance_date DESC,s.name LIMIT 100')->fetchAll();
$pageTitle='Attendance';require 'header.php';?>
<h1>Attendance Management</h1><?php if($message):?><p class="success"><?=e($message)?></p><?php endif;?><?php if($error):?><p class="error"><?=e($error)?></p><?php endif;?>
<div class="form"><h2>Mark attendance</h2><?php if(!$students):?><p>Add students before recording attendance.</p><?php else:?><form method="post" class="stack">
<label>Student<select name="student_id" required><?php foreach($students as $s):?><option value="<?=$s['id']?>"><?=e($s['roll_no'].' - '.$s['name'])?></option><?php endforeach;?></select></label>
<label>Date<input type="date" name="attendance_date" value="<?=date('Y-m-d')?>" required></label><label>Status<select name="status"><option>Present</option><option>Absent</option></select></label><button>Save Attendance</button></form><?php endif;?></div>
<h2>Recent attendance</h2><div class="table-wrap"><table><tr><th>Date</th><th>Roll No.</th><th>Name</th><th>Status</th></tr><?php foreach($rows as $r):?><tr><td><?=e($r['attendance_date'])?></td><td><?=e($r['roll_no'])?></td><td><?=e($r['name'])?></td><td><?=e($r['status'])?></td></tr><?php endforeach;?></table></div>
<?php require 'footer.php';?>
