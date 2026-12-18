<?php
require_once 'config.php';require_admin();if($_SERVER['REQUEST_METHOD']!=='POST'){http_response_code(405);exit('Method not allowed');}
$s=$pdo->prepare('DELETE FROM students WHERE id=?');$s->execute([(int)($_POST['id']??0)]);header('Location: index.php');exit;
