<?php
session_start(); date_default_timezone_set('Asia/Manila');
function envv($k,$d=''){ $v=getenv($k);return $v===false?$d:$v; }
try { $db=new PDO('mysql:host='.envv('MYSQLHOST','127.0.0.1').';port='.envv('MYSQLPORT','3306').';dbname='.envv('MYSQLDATABASE','lostlink_new').';charset=utf8mb4',envv('MYSQLUSER','root'),envv('MYSQLPASSWORD'),[PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION,PDO::ATTR_DEFAULT_FETCH_MODE=>PDO::FETCH_ASSOC]); } catch(Throwable $e){http_response_code(503);exit('Database unavailable. Follow README.md to import schema and configure MySQL.');}
function q($s,$p=[]){global $db;$t=$db->prepare($s);$t->execute($p);return $t;}
function h($v){return htmlspecialchars((string)$v,ENT_QUOTES,'UTF-8');}
function me(){return isset($_SESSION['uid'])?q('SELECT id,name,email,role FROM users WHERE id=?',[$_SESSION['uid']])->fetch():false;}
function staff($u){return $u && in_array($u['role'],['admin','csu'],true);}
function go($p){header('Location: '.$p);exit;}
function flash($msg,$type='success'){$_SESSION['flash']=[$msg,$type];}
function token(){return $_SESSION['csrf']??=bin2hex(random_bytes(32));}
function audit($u,$msg){q('INSERT INTO logs(user_id,action) VALUES(?,?)',[$u['id'],$msg]);}
function storage(){return envv('UPLOAD_DIR',dirname(__DIR__,2).'/lostlink-private');}
function photo(){if(!isset($_FILES['photo'])||$_FILES['photo']['error']===UPLOAD_ERR_NO_FILE)return null;$f=$_FILES['photo'];if($f['error']!==UPLOAD_ERR_OK||$f['size']>5*1024*1024)throw new Exception('Choose an image under 5 MB.');$mime=(new finfo(FILEINFO_MIME_TYPE))->file($f['tmp_name']);$types=['image/jpeg'=>'jpg','image/png'=>'png','image/webp'=>'webp'];if(!isset($types[$mime])||!getimagesize($f['tmp_name']))throw new Exception('Choose a valid JPG, PNG or WEBP image.');$dir=storage();if(!is_dir($dir)&&!mkdir($dir,0700,true))throw new Exception('Photo storage unavailable.');$n=bin2hex(random_bytes(20)).'.'.$types[$mime];if(!move_uploaded_file($f['tmp_name'],$dir.'/'.$n))throw new Exception('Could not save photo.');return $n;}
function required($k,$max=150){$v=trim($_POST[$k]??'');if($v===''||strlen($v)>$max)throw new Exception('Complete the required fields.');return $v;}
function when($k){$v=required($k);$d=DateTimeImmutable::createFromFormat('!Y-m-d\TH:i',$v);if(!$d||$d->format('Y-m-d\TH:i')!==$v||$d>new DateTimeImmutable())throw new Exception('Select a valid past date and time.');return $d->format('Y-m-d H:i:s');}
