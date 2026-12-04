<?php 
function t(callable $f){static $n=0;echo "#",++$n," ";try{$r=$f();echo "ok ",is_object($r)?get_class($r):var_export($r,true),"\n";}catch(\Throwable $e){echo get_class($e),": ",$e->getMessage()," @",basename($e->getFile()),":",$e->getLine(),"\n";}}
function d(...$v){ob_start();foreach($v as $x){var_dump($x);}return preg_replace('/\s+/',' ',trim(ob_get_clean()));}
function j($v){return json_encode($v);}

set_error_handler(function($n,$s,$f,$l){echo "[$n@",basename($f),":$l]";return true;});
function fr(&$a,$b=1){$a=1;return 1;}
function ft(int $a,string ...$r){return $a;}
function fthrow($a){throw new LogicException("in$a");}
function fwarn($a){return $a[5];}
function fdef($a,$b=UNDEF_K){return 1;}
function gthrow($a){yield 1;throw new LogicException('g');}
function gtype(int $a){yield $a;}
class L{ function m(int $a){return $a;} static function s($a,&$b){return 1;} function __call($n,$a){throw new BadMethodCallException($n);} function th($x){throw new DomainException('th');} }
t(function(){$x=1;return call_user_func_array('fr',['a'=>$x]);});
t(function(){$x=1;return call_user_func_array('fr',[$x]);});
t(function(){$x=1;return call_user_func_array(
  'fr',
  ['a'=>$x]);});
t(fn()=>call_user_func_array('ft',['a'=>'x']));
t(fn()=>call_user_func_array('ft',['x']));
t(fn()=>call_user_func_array('ft',['a'=>1,'k'=>[]]));
t(fn()=>call_user_func_array('ft',[1,[]]));
t(fn()=>call_user_func_array('fthrow',['a'=>1]));
t(fn()=>call_user_func_array('fthrow',[1]));
t(fn()=>call_user_func_array('fwarn',['a'=>[]]));
t(fn()=>call_user_func_array('fwarn',[[]]));
t(fn()=>call_user_func_array('fdef',['a'=>1]));
t(fn()=>call_user_func_array('fdef',[1]));
t(fn()=>iterator_to_array(call_user_func_array('gthrow',['a'=>1])));
t(fn()=>call_user_func_array('gtype',['a'=>'x']));
t(fn()=>gtype('x'));
t(fn()=>gtype(...['a'=>'x']));
t(fn()=>call_user_func_array([new L,'m'],['a'=>'x']));
t(fn()=>call_user_func_array([new L,'m'],['x']));
t(fn()=>call_user_func_array([new L,'zz'],['a'=>'x']));
t(fn()=>call_user_func_array([new L,'th'],['x'=>1]));
t(fn()=>call_user_func_array('L::s',['a'=>1,'b'=>2]));
t(fn()=>call_user_func_array('L::s',[1,2]));
t(fn()=>call_user_func_array('ft',['zz'=>1,'a'=>1])+call_user_func_array('ft',[]));
t(fn()=>call_user_func_array('ft',[]));
t(fn()=>call_user_func_array('ft',['r'=>'x']));
t(fn()=>call_user_func_array('fr',['b'=>1]));
t(fn()=>call_user_func_array('fr',['q'=>1]));
t(fn()=>call_user_func_array('fr',[1,'a'=>1]));
t(function(){$f='ft';return $f(...['a'=>'x']);});
t(function(){$f='ft';return $f(...['q'=>'x']);});
t(function(){$f='fthrow';return $f(...['a'=>'x']);});
t(function(){$f=fn(int $a)=>$a;return $f(...['a'=>'x']);});
t(function(){$f=fn(int $a)=>$a;return call_user_func_array($f,['a'=>'x']);});
t(function(){$f=fn($a)=>throw new Exception('c');return call_user_func_array($f,['a'=>'x']);});
t(function(){$f=fn($a)=>$und;return call_user_func_array($f,['a'=>'x']);});
t(fn()=>ft(a:'x'));
t(fn()=>ft(1,k:[]));
t(fn()=>ft(r:1));
t(fn()=>ft(1,...['k'=>[]]));
t(fn()=>(new L)->m(...['a'=>'x']));
t(fn()=>(new L)->th(...['x'=>'x']));
t(fn()=>L::s(...['a'=>1]));
t(fn()=>strlen(...['string'=>[]]));
t(fn()=>call_user_func_array('strlen',['string'=>[]]));
t(fn()=>call_user_func_array('str_repeat',['string'=>'a','times'=>-1]));
t(fn()=>call_user_func_array('array_combine',['keys'=>[1],'values'=>[]]));
t(fn()=>call_user_func_array('intdiv',['num1'=>1,'num2'=>0]));
t(fn()=>call_user_func_array('array_chunk',['array'=>[1],'length'=>0]));
call_user_func_array('fthrow',['a'=>9]);
