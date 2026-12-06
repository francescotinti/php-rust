<?php
$GLOBALS['W']=[];
set_error_handler(function($n,$s){$GLOBALS['W'][]=$n.':'.$s;return true;});
function x($v){return is_float($v)?'f('.var_export($v,true).')':(is_object($v)?get_class($v):(is_array($v)?'['.implode(',',array_map('x',$v)).']':var_export($v,true)));}
function t($f){static $n=0;$n++;$GLOBALS['W']=[];try{$r=x($f());}catch(Throwable $e){$r=get_class($e).': '.$e->getMessage().' L'.$e->getLine();}echo "#$n ",$r,$GLOBALS['W']?' | '.implode(' ; ',$GLOBALS['W']):'',"\n";}
class K{public int|float|bool $p=0; public static int|float|bool $s=0; function __construct(public int|float|bool $q=0){} }
function fp(int|float|bool $a){return $a;}
function fr($a):int|float|bool{return $a;}
function fv(int|float|bool ...$a){return $a;}
function fb(int|float|bool &$a){return $a;}
t(fn()=>fp('1.5'));
t(fn()=>call_user_func_array('fp',['a'=>'1.5']));
t(function(){$o=new K;$r=&$o->p;$r='1e2';return $o->p;});
t(function(){$z='1.0';fb($z);return $z;});
t(fn()=>array_map('fp',[' 1']));
t(fn()=>fv(1,'1 '));
t(fn()=>(new K(' 1.5 '))->q);
t(function(){K::$s='99999999999999999999';return K::$s;});
t(function(){$o=new K;$o->p='-0';return $o->p;});
t(fn()=>fr('0x1A'));
t(fn()=>fp('1abc'));
t(fn()=>call_user_func_array('fp',['a'=>'1abc']));
t(function(){$o=new K;$r=&$o->p;$r='abc';return $o->p;});
t(function(){$z='';fb($z);return $z;});
t(fn()=>array_map('fp',['.5']));
t(fn()=>fv(1,'5.'));
t(fn()=>(new K('1e400'))->q);
t(function(){K::$s='-1.5e-3';return K::$s;});
t(function(){$o=new K;$o->p='9223372036854775807';return $o->p;});
t(fn()=>fr('9223372036854775808'));
t(fn()=>fp('007'));
t(fn()=>call_user_func_array('fp',['a'=>'007']));
t(function(){$o=new K;$r=&$o->p;$r='+3';return $o->p;});
t(function(){$z="1\n";fb($z);return $z;});
t(fn()=>array_map('fp',["\t2.50"]));
t(fn()=>fv(1,'1e2 '));
t(fn()=>(new K('0.0'))->q);
t(function(){K::$s='1E5';return K::$s;});
t(function(){$o=new K;$o->p=true;return $o->p;});
t(fn()=>fr(false));
t(fn()=>fp(1.5));
t(fn()=>call_user_func_array('fp',['a'=>1.5]));
t(function(){$o=new K;$r=&$o->p;$r=2.0;return $o->p;});
t(function(){$z=null;fb($z);return $z;});
t(fn()=>array_map('fp',['12345678901234567890.5']));
t(fn()=>fv(1,'-9223372036854775809'));
t(fn()=>(new K('1_000'))->q);
t(function(){K::$s='INF';return K::$s;});
t(function(){$o=new K;$o->p='NAN';return $o->p;});
t(fn()=>fr('0b11'));
