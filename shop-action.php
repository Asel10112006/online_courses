<?php
require 'config/db.php';require 'includes/shop.php';
if($_SERVER['REQUEST_METHOD']!=='POST'||!hash_equals(shopToken(),(string)($_POST['csrf']??''))){http_response_code(403);exit;}
$id=(int)($_POST['id']??0);$kind=$_POST['kind']??'';if(!in_array($kind,['cart','favorites'],true)){http_response_code(400);exit;}
$s=$pdo->prepare('SELECT id FROM courses WHERE id=?');$s->execute([$id]);if($s->fetch()){if(isset($_POST['remove']))unset($_SESSION[$kind][$id]);else $_SESSION[$kind][$id]=true;}
header('Location: '.($kind==='cart'?'cart.php':'favorites.php'));exit;
