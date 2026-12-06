<?php declare(strict_types=1);
class A{public array $arr=[1,2]; public int $i=1;}
function fs(float|string &$x){return $x;}
function t($f){try{var_dump($f());}catch(Throwable $e){echo get_class($e),":",$e->getMessage(),"\n";}}
t(function(){ $o=new A; $log=[]; foreach($o->arr as $k=>&$v){ fs($v); } unset($v); return $o->arr; });
t(function(){ $o=new A; foreach($o->arr as $k=>&$v){ fs($v); } return 1; });
t(function(){ $a=[1,2]; foreach($a as $k=>&$v){ fs($v); } unset($v); return $a; });
t(function(){ $z=1; fs($z); return $z; });
t(function(){ $z=1; $y=&$z; fs($z); return $z; });