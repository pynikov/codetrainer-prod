<?php
declare(strict_types=1);

function ctOriginTuple(string $url,bool $allowRootPath=false):?array{
 if($url===''||preg_match('/[\x00-\x20\x7f]/',$url))return null;
 $parts=parse_url($url);if(!is_array($parts)||isset($parts['user'])||isset($parts['pass'])||isset($parts['query'])||isset($parts['fragment']))return null;
 if(isset($parts['path'])&&$parts['path']!==''&&(!$allowRootPath||$parts['path']!=='/'))return null;
 $scheme=strtolower($parts['scheme']??'');$host=strtolower(trim($parts['host']??'','[]'));
 if(!in_array($scheme,['http','https'],true)||$host==='')return null;
 if(filter_var($host,FILTER_VALIDATE_IP)===false&&filter_var($host,FILTER_VALIDATE_DOMAIN,FILTER_FLAG_HOSTNAME)===false)return null;
 $port=$parts['port']??($scheme==='https'?443:80);if($port<1||$port>65535)return null;
 return [$scheme,$host,$port];
}
function ctConfiguration(array $config):array{
 foreach(['db_name','db_user','db_password','base_url'] as $field)if(!isset($config[$field])||!is_string($config[$field])||$config[$field]==='')throw new InvalidArgumentException('Incomplete configuration');
 if(!preg_match('/^[A-Za-z0-9_]{1,64}$/D',$config['db_name']))throw new InvalidArgumentException('Invalid database name');
 $host=$config['db_host']??'localhost';$port=$config['db_port']??3306;
 if(!is_string($host)||(filter_var($host,FILTER_VALIDATE_IP)===false&&filter_var($host,FILTER_VALIDATE_DOMAIN,FILTER_FLAG_HOSTNAME)===false))throw new InvalidArgumentException('Invalid database host');
 if((!is_int($port)&&(!is_string($port)||!preg_match('/^[0-9]{1,5}$/D',$port)))||(int)$port<1||(int)$port>65535)throw new InvalidArgumentException('Invalid database port');
 $origin=ctOriginTuple($config['base_url'],true);
 if(!$origin||($origin[0]==='http'&&!in_array($origin[1],['localhost','127.0.0.1','::1'],true)))throw new InvalidArgumentException('Invalid application URL');
 $urlHost=str_contains($origin[1],':')?'['.$origin[1].']':$origin[1];$defaultPort=$origin[0]==='https'?443:80;
 $config['base_url']=$origin[0].'://'.$urlHost.($origin[2]===$defaultPort?'':':'.$origin[2]);
 $config['db_host']=$host;$config['db_port']=(int)$port;
 if(isset($config['session_path'])&&(!is_string($config['session_path'])||!is_dir($config['session_path'])||!is_writable($config['session_path'])))throw new InvalidArgumentException('Invalid session directory');
 return $config;
}
function ctRequestHostAllowed():bool{
 $expected=ctOriginTuple(APP_URL,true);$host=$_SERVER['HTTP_HOST']??'';
 return is_string($host)&&$expected!==null&&ctOriginTuple($expected[0].'://'.$host)===$expected;
}
