<?php
namespace App\X;
function t(callable $f){static $n=0;echo "#",++$n," ";try{$r=$f();echo "ok ",\is_object($r)?\get_class($r):\preg_replace('/\s+/',' ',\var_export($r,true)),"\n";}catch(\Throwable $e){echo \get_class($e),": ",$e->getMessage(),"\n";}}
function strlen($string,$extra){return "mine:$string:$extra";}
function nf($a,$b=2){return [$a,$b];}
function nr($a,&$b,$c){return [$a,$b,$c];}
function nt(int $a,&$b,$c){return [$a,$b,$c];}
class NC{function m($a,$b){return [$a,$b];} static function s($a,$b){return [$a,$b];}}
t(fn()=>strlen(...['extra'=>1,'string'=>'abc']));
t(fn()=>strlen(...['extra'=>1]));
t(fn()=>strlen(...['string'=>'abc']));
t(fn()=>strtoupper(...['string'=>'abc']));
t(fn()=>str_replace(...['subject'=>'abc','search'=>'a','replace'=>'x']));
t(fn()=>str_pad(...['string'=>'a','length'=>3,'pad_string'=>'-']));
t(fn()=>str_pad(...['length'=>3]));
t(fn()=>array_keys(...['array'=>['a'=>1]]));
t(fn()=>nf(...['b'=>1]));
t(fn()=>nf(...['b'=>1,'a'=>2]));
t(fn()=>nf(b:1));
t(fn()=>\App\X\nf(b:1));
t(fn()=>namespace\nf(b:1,a:0));
t(fn()=>\call_user_func_array('App\X\nf',['b'=>1]));
t(fn()=>\call_user_func_array('\App\X\nf',['b'=>1,'a'=>3]));
t(fn()=>\call_user_func_array(__NAMESPACE__.'\nf',['b'=>1,'a'=>3]));
t(fn()=>\call_user_func_array('nf',['b'=>1,'a'=>3]));
t(fn()=>call_user_func_array('App\X\NC::s',['b'=>1]));
t(fn()=>call_user_func_array(['\App\X\NC','s'],['b'=>1,'a'=>2]));
t(fn()=>call_user_func_array([NC::class,'s'],['b'=>1]));
t(fn()=>call_user_func_array([new NC,'m'],['b'=>1]));
t(fn()=>@call_user_func_array('App\X\nr',['b'=>1]));
t(fn()=>@call_user_func_array('App\X\nr',['a'=>1,'b'=>1]));
t(fn()=>@call_user_func_array('App\X\nt',['a'=>'q','b'=>1]));
t(fn()=>@call_user_func_array('\App\X\nt',['a'=>'q','b'=>1]));
t(fn()=>@call_user_func_array('App\X\nt',['c'=>'q','b'=>1]));
t(function(){$e=[];\set_error_handler(function($n,$s)use(&$e){$e[]=$s;return true;});$r=\call_user_func_array('\App\X\nr',['a'=>1,'c'=>2,'b'=>1]);\restore_error_handler();return [$r,$e];});
t(function(){$e=[];\set_error_handler(function($n,$s)use(&$e){$e[]=$s;return true;});$r=\call_user_func_array('App\X\nr',['a'=>1,'c'=>2,'b'=>1]);\restore_error_handler();return [$r,$e];});
t(function(){$e=[];\set_error_handler(function($n,$s)use(&$e){$e[]=$s;return true;});$r=\call_user_func_array('app\x\NR',['a'=>1,'c'=>2,'b'=>1]);\restore_error_handler();return [$r,$e];});
t(function(){$e=[];\set_error_handler(function($n,$s)use(&$e){$e[]=$s;return true;});$r=\call_user_func_array(nr(...),['a'=>1,'c'=>2,'b'=>1]);\restore_error_handler();return [$r,$e];});
t(function(){$f='App\X\nf';return $f(...['b'=>1]);});
t(function(){$f='\App\X\nf';return $f(...['b'=>1,'a'=>4]);});
t(function(){$f='App\X\NC::s';return $f(...['b'=>1]);});
t(function(){return eval('namespace App\X; return nf(b:1);');});
t(function(){return eval('namespace App\X; return nf(...["b"=>1,"a"=>9]);');});
t(function(){return eval('return \App\X\nf(b:1);');});
t(function(){eval('function evf($a,$b){return [$a,$b];}');return \evf(...['b'=>1]);});
t(function(){return \call_user_func_array('evf',['b'=>1]);});
t(function(){return \call_user_func_array('evf',['b'=>1,'a'=>2]);});
t(function(){$f='evf';return $f(...['a'=>1]);});
