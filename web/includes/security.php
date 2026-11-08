<?php
declare(strict_types=1);
require_once __DIR__.'/wdsr-attribution.php';
ini_set('display_errors','0');error_reporting(E_ALL);
function ctCanonicalPath(string $path):string{return $path==='/logout'?'/logout.php':$path;}
function ctGuardError(int $status,string $title,string $message):never{
 http_response_code($status);
 if(!headers_sent()){header('Content-Type: text/html; charset=UTF-8');header('X-Content-Type-Options: nosniff');header("Content-Security-Policy: default-src 'none'; style-src 'self'; font-src 'self'; img-src 'self'; base-uri 'none'; frame-ancestors 'none'");header('X-Robots-Tag: noindex, nofollow');}
 $escape=fn($v)=>htmlspecialchars($v,ENT_QUOTES|ENT_SUBSTITUTE,'UTF-8');
 echo '<!doctype html><html lang="ru"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>'.$escape($title).' — CodeTrainer</title><link rel="icon" href="/assets/img/logo.svg"><link rel="stylesheet" href="/assets/css/original-fonts.css"><link rel="stylesheet" href="/assets/css/portfolio.css?v=20261108-1"></head><body><header class="top"><div class="wrap nav"><a class="brand" href="/"><img src="/assets/img/logo.svg" width="38" height="38" alt="">CodeTrainer</a><nav><a href="/practice.php">Тренажёры</a><a href="/materials.php">Материалы</a></nav></div></header><main class="wrap content"><section class="panel"><p class="eyebrow">'.$status.'</p><h1>'.$escape($title).'</h1><p class="lead">'.$escape($message).'</p><div class="actions"><a class="button" href="/practice.php">К тренажёрам</a><a class="button secondary" href="/">На главную</a></div></section></main><footer><div class="wrap footer">CodeTrainer · Учитесь на практике</div></footer>'.wdsr_attribution_html().'</body></html>';exit;
}

require_once __DIR__.'/environment.php';
$ctPrivatePath=getenv('CODETRAINER_PRIVATE_CONFIG')?:dirname(__DIR__,2).'/private/config.php';
try{$ctConfig=is_file($ctPrivatePath)?require $ctPrivatePath:[];$ctConfig=ctConfiguration(is_array($ctConfig)?$ctConfig:[]);}catch(Throwable $error){ctGuardError(503,'Сервис временно недоступен','Проверьте настройки установки и повторите действие.');}
define('CT_DEMO',true);define('APP_NAME','CodeTrainer');define('APP_ROOT',dirname(__DIR__));
define('APP_URL',rtrim((string)($ctConfig['base_url']??'https://codetrainer.wdsr.ru'),'/'));
define('DB_HOST',$ctConfig['db_host']);define('DB_PORT',$ctConfig['db_port']);define('DB_NAME',$ctConfig['db_name']);define('DB_USER',$ctConfig['db_user']);define('DB_PASS',$ctConfig['db_password']);
date_default_timezone_set('Europe/Moscow');
if(PHP_SAPI!=='cli'){
 header_remove('X-Powered-By');
 header('X-Content-Type-Options: nosniff');header('Referrer-Policy: strict-origin-when-cross-origin');header('X-Frame-Options: DENY');
 header("Content-Security-Policy: default-src 'self'; script-src 'self'; style-src 'self'; img-src 'self' data:; font-src 'self'; connect-src 'none'; object-src 'none'; base-uri 'none'; frame-ancestors 'none'; form-action 'self'");
 if(!ctRequestHostAllowed())ctGuardError(403,'Адрес не соответствует установке','Откройте сайт по настроенному адресу.');
 $ctPath=ctCanonicalPath((string)(parse_url($_SERVER['REQUEST_URI']??'/',PHP_URL_PATH)??'/'));
 header('X-Robots-Tag: '.(in_array($ctPath,['/','/index.php','/about.php','/categories.php'],true)?'index, follow':'noindex, nofollow, noarchive'));header('Cache-Control: no-store, private');
 $ctMethod=$_SERVER['REQUEST_METHOD']??'GET';if((int)($_SERVER['CONTENT_LENGTH']??0)>8192){ctGuardError(413,'Запрос слишком большой','Уменьшите объём отправляемых данных и повторите действие.');}if(!in_array($ctMethod,['GET','HEAD','POST'],true)){header('Allow: GET, HEAD, POST');ctGuardError(405,'Метод не поддерживается','Откройте страницу обычным переходом по ссылке.');}
 $ctEntry=basename($_SERVER['SCRIPT_FILENAME']??'');if($ctMethod==='POST'&&!in_array($ctEntry,['login.php','logout.php'],true)){ctGuardError(403,'Изменение недоступно','В демонстрационном кабинете доступен просмотр. Личная практика работает в разделе тренажёров.');}
 if(count($_GET)>20){ctGuardError(400,'Некорректный адрес','Откройте страницу из меню или сбросьте фильтры.');}
 foreach($_GET as $ctKey=>$ctValue){if(!is_string($ctValue)||strlen($ctValue)>512){ctGuardError(400,'Некорректный параметр','Проверьте адрес или откройте страницу из каталога.');}if(in_array(strtolower((string)$ctKey),['action','delete','remove','save','update','create','generate','execute'],true)){ctGuardError(403,'Действие недоступно','В демонстрационном кабинете доступен просмотр учебной истории.');}}
 session_name('CODETRAINER_PORTFOLIO');ini_set('session.use_strict_mode','1');ini_set('session.use_only_cookies','1');
 if(!empty($ctConfig['session_path'])&&is_dir($ctConfig['session_path']))session_save_path($ctConfig['session_path']);
 session_set_cookie_params(['lifetime'=>0,'path'=>'/','secure'=>str_starts_with(APP_URL,'https://'),'httponly'=>true,'samesite'=>'Lax']);session_start();
 if(isset($_SESSION['last_activity'])&&time()-(int)$_SESSION['last_activity']>1800){$_SESSION=[];session_regenerate_id(true);}$_SESSION['last_activity']=time();
}
function e(mixed $v):string{return htmlspecialchars((string)$v,ENT_QUOTES|ENT_SUBSTITUTE,'UTF-8');}
function getDbConnection():PDO{static $pdo;if(!$pdo){$pdo=new PDO('mysql:host='.DB_HOST.';port='.DB_PORT.';dbname='.DB_NAME.';charset=utf8mb4',DB_USER,DB_PASS,[PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION,PDO::ATTR_DEFAULT_FETCH_MODE=>PDO::FETCH_ASSOC,PDO::ATTR_EMULATE_PREPARES=>false]);if(PHP_SAPI!=='cli')$pdo->exec('SET SESSION TRANSACTION READ ONLY');}return $pdo;}
function isLoggedIn():bool{return isset($_SESSION['user_id'])&&in_array($_SESSION['user_role']??'',['user','admin'],true);}
function isAdmin():bool{return isLoggedIn()&&$_SESSION['user_role']==='admin';}
function redirect(string $url):never{if($url!==APP_URL&&!str_starts_with($url,APP_URL.'/'))$url=APP_URL.'/';header('Location: '.$url,true,303);exit;}
function generateCsrfToken():string{if(!isset($_SESSION['csrf_token']))$_SESSION['csrf_token']=bin2hex(random_bytes(32));return $_SESSION['csrf_token'];}
function validateCsrfToken(mixed $t):bool{return is_string($t)&&strlen($t)===64&&isset($_SESSION['csrf_token'])&&hash_equals($_SESSION['csrf_token'],$t);}
function ctOriginAllowed():bool{$origin=$_SERVER['HTTP_ORIGIN']??'';return $origin===''||(is_string($origin)&&ctOriginTuple($origin)===ctOriginTuple(APP_URL,true));}
function cleanInput(mixed $v):string{return is_scalar($v)?trim((string)$v):'';}
function setFlashMessage(string $type,string $message):void{$_SESSION['flash']=['type'=>in_array($type,['success','danger','warning','info'],true)?$type:'info','message'=>$message];}
function getFlashMessage():?array{$v=$_SESSION['flash']??null;unset($_SESSION['flash']);return is_array($v)?$v:null;}
function getSetting(string $key):mixed{return null;}
set_exception_handler(function(Throwable $error):void{error_log('CodeTrainer request failed: '.get_class($error));ctGuardError(503,'Сервис временно недоступен','Попробуйте открыть страницу немного позже.');});
