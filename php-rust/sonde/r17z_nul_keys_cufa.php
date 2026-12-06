<?php set_error_handler(function($n,$s){echo "[$s]";return true;});
function t($f){static $n=0;$n++;try{echo "#$n ",json_encode(array_map(fn($k)=>bin2hex((string)$k),array_keys($f()))),"\n";}catch(Throwable $e){echo "#$n ",get_class($e),": ",bin2hex($e->getMessage()),"\n";}}
function v(...$r){return $r;}
function w($a=1){return ['a'=>$a];}
class P{private $x=1; protected $y=2; public $z=3;}
t(fn()=>call_user_func_array('v',["a\0b"=>1]));
t(fn()=>call_user_func_array('v',["a\0b"=>1,"a"=>2]));
t(fn()=>v(...["a\0"=>1,"a\x001"=>2]));
t(fn()=>call_user_func_array('w',["a\0b"=>1]));
t(fn()=>v(...(array)new P));
t(function(){$f='v';return $f(...["q\x002"=>1,"q"=>2]);});