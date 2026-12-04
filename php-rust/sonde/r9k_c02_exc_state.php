<?php declare(strict_types=1);
function t(callable $f){static $n=0;echo "#",++$n," ";try{$r=$f();echo "ok ",is_object($r)?get_class($r):json_encode($r),"\n";}catch(\Throwable $e){echo get_class($e),": ",preg_replace('/,? called in.*| in \/.*/','',$e->getMessage()),"\n";}}
set_error_handler(function($no,$s){echo "[E$no ",preg_replace('/,? called in.*| in \/.*/','',$s),"]";return true;});
function f(int $a,string $b='b'){return "$a$b";}
function boom($a,$b=1){throw new RuntimeException("boom$a$b");}
function dflt($a,$b=new ArrayObject([1]),$c=UNDEF_CONST_X){return 1;}
class W{function __destruct(){echo "(d)";}}
function keep($a,$w=null){return $a;}
t(fn()=>call_user_func_array('f',['a'=>'x']));
t(fn()=>call_user_func_array('f',['b'=>5,'a'=>1]));
t(fn()=>call_user_func_array('f',['a'=>1,'b'=>'z','q'=>1]));
t(fn()=>call_user_func_array('f',['a'=>1.5]));
t(fn()=>call_user_func_array('f',['a'=>null]));
t(fn()=>call_user_func_array('f',['a'=>true]));
t(fn()=>call_user_func_array('boom',['b'=>2,'a'=>1]));
t(function(){$r=[];for($i=0;$i<3;$i++){try{call_user_func_array('f',['zz'=>$i]);}catch(Error $e){$r[]=$i;}}$r[]=call_user_func_array('f',['a'=>7]);return $r;});
t(function(){$r=[];for($i=0;$i<3;$i++){try{$g='f';$g(...['zz'=>$i]);}catch(Error $e){$r[]=$i;}}$r[]=f(a:7);return $r;});
t(function(){$r=[];foreach([['a'=>1],['x'=>1],[1,'a'=>2],['b'=>'q'],['a'=>2,'b'=>'c']] as $p){try{$r[]=call_user_func_array('f',$p);}catch(Throwable $e){$r[]=get_class($e);}}return $r;});
t(fn()=>call_user_func_array('dflt',['a'=>1,'c'=>2]));
t(fn()=>call_user_func_array('dflt',['a'=>1]));
t(fn()=>call_user_func_array('keep',['w'=>new W,'a'=>1]));
t(fn()=>call_user_func_array('keep',['w'=>new W,'zz'=>1]));
t(function(){try{return call_user_func_array('boom',['a'=>1]);}finally{echo "(fin)";}});
t(function(){try{call_user_func_array('boom',['a'=>1]);}catch(RuntimeException $e){return $e->getTrace()[0]['function'];}});
t(function(){try{call_user_func_array('boom',['a'=>1,'b'=>2]);}catch(RuntimeException $e){return array_column($e->getTrace(),'function');}});
t(function(){try{call_user_func_array('boom',['a'=>1,'b'=>2]);}catch(RuntimeException $e){return $e->getTrace()[0]['args']??'noargs';}});
t(function(){try{call_user_func_array('f',['a'=>'x']);}catch(TypeError $e){return $e->getLine()>0;}});
t(fn()=>1+call_user_func_array('f',['a'=>1,'b'=>'']));
t(fn()=>[call_user_func_array('f',['a'=>1]),call_user_func_array('f',['b'=>'q','a'=>2]),call_user_func_array('f',[3,'b'=>'r'])]);
t(fn()=>str_repeat(call_user_func_array('f',['a'=>1]),call_user_func_array('intdiv',['num1'=>6,'num2'=>3])));
t(fn()=>call_user_func_array('intdiv',['num2'=>3,'num1'=>6]));
t(fn()=>call_user_func_array('intdiv',['num2'=>0,'num1'=>6]));
t(fn()=>call_user_func_array('intdiv',['num1'=>6]));
t(fn()=>call_user_func_array('intdiv',['a'=>6,'b'=>2]));
t(fn()=>call_user_func_array('strlen',['string'=>5]));
t(fn()=>call_user_func_array('strlen',['str'=>'abc']));
t(fn()=>call_user_func_array('in_array',['haystack'=>[1,2],'needle'=>'1','strict'=>true]));
t(fn()=>call_user_func_array('in_array',['needle'=>'1','haystack'=>[1,2]]));
t(fn()=>call_user_func_array('array_slice',['array'=>[1,2,3,4],'offset'=>1,'preserve_keys'=>true]));
t(fn()=>call_user_func_array('implode',['separator'=>',','array'=>[1,2]]));
t(fn()=>call_user_func_array('implode',['array'=>[1,2],'separator'=>',']));
t(fn()=>call_user_func_array('array_merge',['a'=>[1],'b'=>[2]]));
t(fn()=>call_user_func_array('max',['a'=>1,'b'=>2]));
t(fn()=>call_user_func_array('sprintf',['format'=>'%d-%d','values'=>1]));
t(fn()=>call_user_func_array('sprintf',['%d-%d','a'=>1,'b'=>2]));
t(fn()=>call_user_func_array('json_encode',['value'=>[1],'flags'=>JSON_PRETTY_PRINT]));
t(fn()=>call_user_func_array('number_format',['num'=>1234.5,'decimals'=>1,'thousands_separator'=>' ']));
t(fn()=>call_user_func_array('array_fill',['start_index'=>2,'count'=>2,'value'=>'v']));
t(fn()=>call_user_func_array('array_fill',['value'=>'v','count'=>2,'start_index'=>2]));
t(fn()=>call_user_func_array('htmlspecialchars',['string'=>'<a>','double_encode'=>false]));
t(fn()=>call_user_func_array('array_keys',['array'=>[1,2,1],'filter_value'=>1]));
t(fn()=>call_user_func_array('range',['end'=>3,'start'=>1]));
