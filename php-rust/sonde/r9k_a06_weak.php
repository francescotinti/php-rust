<?php 
function t(callable $f){static $n=0;echo "#",++$n," ";try{$r=$f();echo "ok ",is_object($r)?get_class($r):json_encode($r),"\n";}catch(\Throwable $e){echo get_class($e),": ",preg_replace('/,? called in.*| in \/.*/','',$e->getMessage()),"\n";}}
set_error_handler(function($no,$s){echo "[E$no ",preg_replace('/,? called in.*| in \/.*/','',$s),"]";return true;});
function f(int $a,string $b='b',?float $c=null){return [$a,$b,$c];}
function u(int|string $a,float|bool $b=false){return [$a,$b];}
class S{function m(int $a,int ...$r){return [$a,$r];} static function s(float $x,int $y=0){return [$x,$y];} function __invoke(string $s,bool $b=false){return [$s,$b];}}
t(fn()=>call_user_func_array('f',['a'=>'5']));
t(fn()=>call_user_func_array('f',['b'=>5,'a'=>'5']));
t(fn()=>call_user_func_array('f',['c'=>'1.5','a'=>5.0]));
t(fn()=>call_user_func_array('f',['a'=>5.5]));
t(fn()=>call_user_func_array('f',['a'=>'x']));
t(fn()=>call_user_func_array('f',['a'=>null]));
t(fn()=>call_user_func_array('f',['a'=>true,'b'=>false]));
t(fn()=>call_user_func_array('f',['c'=>3,'a'=>1]));
t(fn()=>call_user_func_array('u',['b'=>'1','a'=>1.0]));
t(fn()=>call_user_func_array('u',['b'=>5,'a'=>'7']));
t(fn()=>call_user_func_array('u',['a'=>1.5]));
t(fn()=>call_user_func_array([new S,'m'],['a'=>'1','k'=>'2']));
t(fn()=>call_user_func_array([new S,'m'],['1','2','k'=>'3']));
t(fn()=>call_user_func_array([new S,'m'],['1','2','k'=>'x']));
t(fn()=>call_user_func_array('S::s',['y'=>'2','x'=>'1']));
t(fn()=>call_user_func_array('S::s',['x'=>1]));
t(fn()=>call_user_func_array(new S,['b'=>1,'s'=>5]));
t(function(){$g='f';return $g(...['a'=>'5']);});
t(function(){$g='f';return $g(...['c'=>'2','a'=>'5']);});
t(function(){$g=f(...);return $g(...['a'=>'5','b'=>1.5]);});
t(function(){$g=fn(int $a,string $b='z')=>[$a,$b];return $g(...['b'=>1,'a'=>'5']);});
t(function(){$g=[new S,'m'];return $g(...['a'=>'5','z'=>'6']);});
t(function(){$g=new S;return $g(...['s'=>1.5,'b'=>'']);});
t(fn()=>f(...['a'=>'5']));
t(fn()=>f(a:'5',c:'2'));
t(fn()=>(new S)->m(...['a'=>'5','z'=>'6']));
t(fn()=>S::s(...['y'=>'2','x'=>'1']));
t(fn()=>array_map(fn($p)=>call_user_func_array('f',$p),[['a'=>'1'],['a'=>'2','b'=>3]]));
t(fn()=>call_user_func_array('f',['a'=>'5 ']));
t(fn()=>call_user_func_array('f',['a'=>' 5']));
t(fn()=>call_user_func_array('f',['a'=>'5x']));
t(fn()=>call_user_func_array('f',['a'=>PHP_INT_MAX+1]));
t(fn()=>call_user_func_array('f',['a'=>[]]));
t(fn()=>call_user_func_array('f',['a'=>new S]));
t(fn()=>call_user_func_array('strlen',['string'=>5]));
t(fn()=>call_user_func_array('str_repeat',['times'=>'2','string'=>7]));
t(fn()=>call_user_func_array('intdiv',['num2'=>'3','num1'=>'6']));
