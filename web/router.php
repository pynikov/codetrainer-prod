<?php
$path=rawurldecode((string)(parse_url($_SERVER['REQUEST_URI']??'/',PHP_URL_PATH)??'/'));
if(str_contains($path,'..')||preg_match('~(?:^|/)[.]|^/(?:includes|templates|logs|tests|config)(?:/|$)~',$path)){http_response_code(404);exit('Страница не найдена.');}
if(str_starts_with($path,'/assets/')&&is_file(__DIR__.$path)&&preg_match('/\.(?:css|js|svg|png|jpg|jpeg|woff2)$/D',$path))return false;
if(in_array($path,['/robots.txt','/sitemap.xml'],true)&&is_file(__DIR__.$path))return false;
$allowed=['/','/index.php','/about.php','/materials.php','/practice.php','/categories.php','/questions.php','/question.php','/login.php','/logout.php','/register.php','/profile.php','/knowledge_base.php','/admin/','/admin/index.php','/admin/categories.php','/admin/questions.php','/admin/users.php','/admin/settings.php'];
if(!in_array($path,$allowed,true)){http_response_code(404);exit('Страница не найдена.');}
$file=$path==='/'?'/index.php':($path==='/admin/'?'/admin/index.php':$path);$_SERVER['SCRIPT_FILENAME']=__DIR__.$file;require __DIR__.$file;

