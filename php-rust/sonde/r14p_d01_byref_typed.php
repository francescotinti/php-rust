<?php declare(strict_types=1);
function t(callable $f){static $n=0;$n++;echo "#$n ";try{$r=$f();echo "ok ",is_object($r)?get_class($r):json_encode($r),"\n";}catch(\Throwable $e){echo get_class($e),": ",$e->getMessage(),"\n";}}
function tl(callable $f){static $n=500;$n++;try{$r=$f();echo "#$n ok ",json_encode($r),"\n";}catch(\Throwable $e){echo "#$n ",get_class($e),": ",$e->getMessage(),"\n#{$n}L ",$e->getLine(),"\n#{$n}F ",basename($e->getFile()),"\n#{$n}T ",count($e->getTrace()),"\n#{$n}s ",str_replace("\n"," | ",preg_replace('~/\S*/~','',$e->getTraceAsString())),"\n";}}

function d($v){return gettype($v).":".json_encode($v);}
function rf(float &$a){return d($a);}
function rfs(float|string &$a){return d($a);}
function rif(int|float &$a){return d($a);}
function rqf(?float &$a){return d($a);}
function rfb(float|bool &$a){return d($a);}
function rs(string &$a){return d($a);}
function ri(int &$a){return d($a);}
function rfn(float|null|string &$a=null){return d($a);}
function rv(float|string &...$r){return d($r);}
function rm(float|string &$a, float|string $b){return d([$a,$b]);}
class K{ function m(float|string &$a){return d($a);} static function s(K|float &$a){return d($a);} function __construct(public float|string $p="x"){} function w(float|string &$a){$a=5;return d($a);} }
$vals=['i'=>5,'f'=>1.5,'s'=>"5",'n'=>null,'t'=>true,'a'=>[1]];
foreach(['rf','rfs','rif','rqf','rfb','rs','ri','rfn','rv'] as $fn){ foreach($vals as $vn=>$v){
  t(function() use($fn,$v,$vn){$x=$v;$r=$fn($x);return "$fn($vn) $r after ".d($x);});
}}
t(function(){$x=5;$r=rm($x,6);return $r.d($x);});
t(function(){$x=5;$r=rm(b:6,a:$x);return $r.d($x);});
t(function(){$x=5;$r=(new K)->m($x);return $r.d($x);});
t(function(){$x=5;$r=K::s($x);return $r.d($x);});
t(function(){$x=5;$r=(new K)->w($x);return $r.d($x);});
t(function(){$x=5;$r=call_user_func_array('rfs',[&$x]);return $r.d($x);});
t(function(){$x=5;$r=@call_user_func_array('rfs',[$x]);return $r.d($x);});
t(function(){$x=5;$r=call_user_func_array('rf',[&$x]);return $r.d($x);});
t(function(){$x=5;$f='rfs';$r=$f($x);return $r.d($x);});
t(function(){$x=5;$f=rfs(...);$r=$f($x);return $r.d($x);});
t(function(){$x=5;$f=fn(float|string &$a)=>d($a);$r=$f($x);return $r.d($x);});
t(function(){$a=[5];$r=rfs($a[0]);return $r.d($a);});
t(function(){$o=new stdClass;$o->p=5;$r=rfs($o->p);return $r.d($o->p);});
t(function(){$o=new K;$r=rfs($o->p);return $r.d($o->p);});
t(function(){$r=rfs($undef);return $r;});
t(function(){$a=[];$r=rfs($a['k']);return $r.d($a);});
t(function(){$x=5;$y=&$x;$r=rfs($y);return $r.d($x);});
t(function(){$x=5;$r=rv($x,$x);return $r.d($x);});
t(function(){$x=5;$y=1.5;$r=rv($y,$x);return $r.d($x);});
t(function(){$x=5;$r=rfs(...[&$x]);return $r.d($x);});
t(function(){$x=5;$a=[&$x];$r=array_map('rfs',$a);return d($r).d($x);});
t(function(){$x=PHP_INT_MAX;$r=rfs($x);return $r.d($x);});

