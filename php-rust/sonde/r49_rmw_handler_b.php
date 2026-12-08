<?php
function t($n,$f){ echo "#$n "; $f(); echo "\n"; }
class C { public $p; public $arr=[]; }
t(1,function(){ set_error_handler(function($n,$s) use(&$u){ echo "[H:$s]"; $u = 100; }); $u++; var_dump($u); });
t(2,function(){ set_error_handler(function($n,$s) use(&$u){ echo "[H:$s]"; $u = 100; }); $u += 5; var_dump($u); });
t(3,function(){ set_error_handler(function($n,$s) use(&$u){ echo "[H:$s]"; $u = 100; }); $u .= 'x'; var_dump($u); });
t(4,function(){ $a=[]; set_error_handler(function($n,$s) use(&$a){ echo "[H:$s]"; $a = ['k'=>100]; }); $a['k']++; var_dump($a); });
t(5,function(){ $a=[]; set_error_handler(function($n,$s) use(&$a){ echo "[H:$s]"; $a = ['k'=>100]; }); $a['k'] += 5; var_dump($a); });
t(6,function(){ $a=[]; set_error_handler(function($n,$s) use(&$a){ echo "[H:$s]"; $a = ['k'=>100]; }); $a['k'] .= 'x'; var_dump($a); });
t(7,function(){ $m='5 apples'; set_error_handler(function($n,$s) use(&$m){ echo "[H:$s]"; $m = 100; }); $m += 1; var_dump($m); });
t(8,function(){ $m='a'; $q=[1]; set_error_handler(function($n,$s) use(&$m){ echo "[H:$s]"; $m = 100; }); $m .= $q; var_dump($m); });
t(9,function(){ $c=new C; unset($c->p); set_error_handler(function($n,$s) use($c){ echo "[H:$s]"; $c->p = 100; }); $c->p++; var_dump($c->p); });
t(10,function(){ $c=new C; unset($c->p); set_error_handler(function($n,$s) use($c){ echo "[H:$s]"; $c->p = 100; }); ++$c->p; var_dump($c->p); });
t(11,function(){ $c=new C; unset($c->p); set_error_handler(function($n,$s) use($c){ echo "[H:$s]"; $c->p = 100; }); $c->p += 5; var_dump($c->p); });
t(12,function(){ $c=new C; unset($c->p); set_error_handler(function($n,$s) use($c){ echo "[H:$s]"; $c->p = 100; }); $c->p .= 'x'; var_dump($c->p); });
t(13,function(){ $c=new C; set_error_handler(function($n,$s) use($c){ echo "[H:$s]"; unset($c->d); }); $c->d = 5; var_dump($c->d); });
t(14,function(){ $c=new C; set_error_handler(function($n,$s) use($c){ echo "[H:$s]"; unset($c->d); }); $c->d += 5; var_dump($c->d); });
t(15,function(){ $c=new C; set_error_handler(function($n,$s) use($c){ echo "[H:$s]"; unset($c->d); }); $c->d++; var_dump($c->d); });
t(16,function(){ $c=new C; $c->p='a'; $q=[1]; set_error_handler(function($n,$s) use($c){ echo "[H:$s]"; $c->p = 100; }); $c->p .= $q; var_dump($c->p); });
t(17,function(){ $a=['k'=>'a']; $q=[1]; set_error_handler(function($n,$s) use(&$a){ echo "[H:$s]"; $a['k'] = 100; }); $a['k'] .= $q; var_dump($a); });
t(18,function(){ $m='a'; $q=[1]; set_error_handler(function($n,$s) use(&$m){ echo "[H:$s]"; $m = 100; }); $m = $m . $q; var_dump($m); });
t(19,function(){ static $s; set_error_handler(function($n,$s2) { echo "[H:$s2]"; }); $x = $s + $zz; var_dump($x); });
t(20,function(){ $m=PHP_INT_MAX; set_error_handler(function($n,$s) use(&$m){ echo "[H:$s]"; $m = 100; }); $m++; var_dump($m); $n=null; $n--; var_dump($n); });
