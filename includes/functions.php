<?php
require_once __DIR__.'/../config/database.php';
function e($v){return htmlspecialchars((string)$v,ENT_QUOTES,'UTF-8');}
function slugify($s){$s=iconv('UTF-8','ASCII//TRANSLIT',$s) ?: $s;$s=preg_replace('/[^a-zA-Z0-9]+/','-',strtolower($s));return trim($s,'-');}
function logged_in(){return !empty($_SESSION['admin_id']);}
function require_admin(){if(!logged_in()){header('Location: admin/login.php');exit;}}
function csrf(){if(empty($_SESSION['csrf']))$_SESSION['csrf']=bin2hex(random_bytes(24));return $_SESSION['csrf'];}
function verify_csrf(){if(!hash_equals($_SESSION['csrf']??'',$_POST['csrf']??''))die('Invalid request token.');}
function flash($msg,$type='ok'){$_SESSION['flash']=[$msg,$type];}
function get_flash(){ $x=$_SESSION['flash']??null; unset($_SESSION['flash']); return $x; }
function find_movie($slug){$s=db()->prepare("SELECT * FROM movies WHERE slug=? LIMIT 1");$s->execute([$slug]);return $s->fetch();}
function find_series($slug){$s=db()->prepare("SELECT * FROM series WHERE slug=? LIMIT 1");$s->execute([$slug]);return $s->fetch();}
function movie_servers($id,$type='stream'){
 $s=db()->prepare("SELECT s.* FROM servers s JOIN movie_servers ms ON ms.server_id=s.id WHERE ms.movie_id=? AND s.server_type=? AND s.active=1 ORDER BY s.sort_order,s.id");$s->execute([$id,$type]);return $s->fetchAll();
}
function episode_servers($id,$type='stream'){
 $s=db()->prepare("SELECT s.* FROM servers s JOIN episode_servers es ON es.server_id=s.id WHERE es.episode_id=? AND s.server_type=? AND s.active=1 ORDER BY s.sort_order,s.id");$s->execute([$id,$type]);return $s->fetchAll();
}
function ad($placement){
 $s=db()->prepare("SELECT * FROM ads WHERE placement=? AND active=1 ORDER BY RAND() LIMIT 1");$s->execute([$placement]);return $s->fetch();
}
function media_url($v){return $v ?: 'https://placehold.co/600x900/111111/e50914?text=EgyFlix';}
