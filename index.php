<?php
require_once 'config.php';$q=trim($_GET['q']??'');
$sql='SELECT * FROM students';$params=[];
if($q!==''){$sql.=' WHERE roll_no LIKE ? OR name LIKE ? OR course LIKE ?';$like="%$q%";$params=[$like,$like,$like];}
$sql.=' ORDER BY name';$s=$pdo->prepare($sql);$s->execute($params);$students=$s->fetchAll();
$pageTitle='Student Records';require 'header.php';?>
<div class="heading"><div><h1>Student Records</h1><p>Manage student information in one place.</p></div>
<?php if(!empty($_SESSION['admin_id'])):?><a class="button" href="add_student.php">+ Add Student</a><?php endif;?></div>
<form method="get" class="search"><input name="q" value="<?=e($q)?>" placeholder="Search by name, roll number or course"><button>Search</button></form>
<div class="table-wrap"><table><thead><tr><th>Roll No.</th><th>Name</th><th>Email</th><th>Course</th><th>Semester</th><?php if(!empty($_SESSION['admin_id'])):?><th>Actions</th><?php endif;?></tr></thead><tbody>
<?php foreach($students as $st):?><tr><td><?=e($st['roll_no'])?></td><td><?=e($st['name'])?></td><td><?=e($st['email'])?></td><td><?=e($st['course'])?></td><td><?=e($st['semester'])?></td>
<?php if(!empty($_SESSION['admin_id'])):?><td class="actions"><a href="edit_student.php?id=<?=$st['id']?>">Edit</a>
<form method="post" action="delete_student.php" class="delete-form"><input type="hidden" name="id" value="<?=$st['id']?>"><button class="danger">Delete</button></form></td><?php endif;?></tr><?php endforeach;?>
<?php if(!$students):?><tr><td colspan="6">No student records found.</td></tr><?php endif;?></tbody></table></div>
<?php require 'footer.php';?>
