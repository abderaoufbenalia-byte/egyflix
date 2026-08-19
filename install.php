<?php
require_once 'config/config.php';
$pdo=new PDO('mysql:host='.DB_HOST.';charset=utf8mb4',DB_USER,DB_PASS,[PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION]);
$sql=file_get_contents(__DIR__.'/database.sql');
$sql=preg_replace('/^CREATE DATABASE.*?;\s*/mi','',$sql);
$sql=preg_replace('/^USE .*?;\s*/mi','',$sql);
$ok=true;$err='';
try{$pdo->exec($sql);}catch(Throwable $e){$ok=false;$err=$e->getMessage();}
if($ok){
 $hash=password_hash('ChangeThisPassword!',PASSWORD_DEFAULT);
 $pdo->prepare("INSERT INTO admins(username,password_hash) VALUES(?,?) ON DUPLICATE KEY UPDATE password_hash=VALUES(password_hash)")->execute(['admin',$hash]);
 $genres=['Action','Comedy','Drama','Horror','Romance','Sci-Fi','Thriller','Animation','Crime','Adventure'];
 foreach($genres as $g)$pdo->prepare("INSERT IGNORE INTO genres(name,slug) VALUES(?,?)")->execute([$g,slugify($g)]);
}
?><!doctype html><html><head><meta name="viewport" content="width=device-width,initial-scale=1"><link rel="stylesheet" href="admin/assets/admin.css"><title>EgyFlix Installer</title></head><body><main style="max-width:650px;margin:8vh auto"><div class="panel"><h1>EgyFlix Installer</h1><?php if($ok):?><p>Installation complete.</p><p><b>Admin username:</b> admin<br><b>Temporary password:</b> ChangeThisPassword!</p><p class="danger">Delete install.php immediately and change the password after logging in.</p><a class="btn" href="admin/login.php">Open Admin</a><?php else:?><p class="danger">Installation failed: <?=e($err)?></p><?php endif;?></div></main></body></html>