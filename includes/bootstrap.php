<?php
declare(strict_types=1);
if(session_status()!==PHP_SESSION_ACTIVE){session_set_cookie_params(['httponly'=>true,'secure'=>!empty($_SERVER['HTTPS'])&&$_SERVER['HTTPS']!=='off','samesite'=>'Lax']);session_start();}
$configFile=__DIR__.'/../config.php';
if(!is_file($configFile)){http_response_code(500);exit('Missing config.php. Copy config.example.php and configure MySQL.');}
$config=require $configFile;
function db():PDO{static $pdo=null;global $config;if($pdo===null){$dsn="mysql:host={$config['db_host']};port={$config['db_port']};dbname={$config['db_name']};charset=utf8mb4";$pdo=new PDO($dsn,$config['db_user'],$config['db_pass'],[PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION,PDO::ATTR_DEFAULT_FETCH_MODE=>PDO::FETCH_ASSOC,PDO::ATTR_EMULATE_PREPARES=>false]);}return $pdo;}
function e(?string $s):string{return htmlspecialchars($s??'',ENT_QUOTES|ENT_SUBSTITUTE,'UTF-8');}
function csrf_token():string{if(empty($_SESSION['csrf_token']))$_SESSION['csrf_token']=bin2hex(random_bytes(32));return $_SESSION['csrf_token'];}
function verify_csrf():void{$s=$_POST['csrf_token']??'';if(!is_string($s)||!hash_equals(csrf_token(),$s)){http_response_code(419);exit('Form expired. Refresh and try again.');}}
function require_admin():void{if(empty($_SESSION['admin_id'])){header('Location: login.php');exit;}}
