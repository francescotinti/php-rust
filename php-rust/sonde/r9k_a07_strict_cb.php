<?php declare(strict_types=1);
function t(callable $f){static $n=0;echo "#",++$n," ";try{$r=$f();echo "ok ",is_object($r)?get_class($r):json_encode($r),"\n";}catch(\Throwable $e){echo get_class($e),": ",preg_replace('/,? called in.*| in \/.*/','',$e->getMessage()),"\n";}}
set_error_handler(function($no,$s){echo "[E$no ",preg_replace('/,? called in.*| in \/.*/','',$s),"]";return true;});
function f(int $a,string $b='b'){return [$a,$b];}
function w(float|string $a,float|string $b='b'){return [$a,$b];}
class S{function m(float|string $a,self|float $b=1.5){return [$a,is_object($b)?'obj':$b];} static function s(?float $x,int|float $y=0){return [$x,$y];}}
function lib($cb,$args){return call_user_func_array($cb,$args);}
t(fn()=>call_user_func_array('f',['a'=>'5']));
t(fn()=>call_user_func_array('f',['b'=>5,'a'=>5]));
t(fn()=>call_user_func_array('f',['a'=>5.0]));
t(fn()=>call_user_func_array('w',['a'=>5]));
t(fn()=>call_user_func_array('w',['b'=>5,'a'=>6]));
t(fn()=>call_user_func_array('w',['b'=>5]));
t(fn()=>call_user_func_array('w',[5,'b'=>6]));
t(fn()=>call_user_func_array('w',[5,6]));
t(fn()=>call_user_func_array([new S,'m'],['b'=>5,'a'=>6]));
t(fn()=>call_user_func_array([new S,'m'],['a'=>true]));
t(fn()=>call_user_func_array([new S,'m'],['a'=>1,'b'=>new S]));
t(fn()=>call_user_func_array('S::s',['y'=>5,'x'=>6]));
t(fn()=>call_user_func_array('S::s',['x'=>null,'y'=>'1']));
t(fn()=>call_user_func_array('S::s',['x'=>'1']));
t(fn()=>array_map('f',['5'],[6]));
t(fn()=>array_map(fn($p)=>call_user_func_array('f',$p),[['a'=>1],['a'=>2,'b'=>'3']]));
t(fn()=>array_map(fn($p)=>call_user_func_array('f',['a'=>$p]),['1']));
t(function(){$r=[];try{array_map(fn($p)=>call_user_func_array('f',['zz'=>$p]),[1]);}catch(Error $e){$r[]=$e->getMessage();}try{$r[]=f('5');}catch(TypeError $e){$r[]='TE';}$r[]=array_map('f',['5']);return $r;});
t(function(){$r=[];$a=[2,1];usort($a,function($x,$y)use(&$r){$r[]=call_user_func_array('w',['a'=>$x,'b'=>$y]);return $x<=>$y;});try{$r[]=f('5');}catch(TypeError $e){$r[]='TE';}return $r;});
t(function(){$r=[];$r[]=array_map('f',['7']);$r[]=call_user_func_array('w',['a'=>1]);try{$r[]=call_user_func_array('f',['a'=>'7']);}catch(TypeError $e){$r[]='TE';}try{$r[]=call_user_func_array('f',['7']);}catch(TypeError $e){$r[]='TE';}return $r;});
t(function(){$r=[];try{$r[]=array_map(fn($p)=>call_user_func_array('f',['a'=>$p]),['1']);}catch(TypeError $e){$r[]='TE1';}try{$r[]=array_map('f',['1']);}catch(TypeError $e){$r[]='TE2';}return $r;});
t(fn()=>array_map(fn(int $x)=>call_user_func_array(fn(int $y)=>$y,['y'=>$x]),['3']));
t(fn()=>lib('f',['a'=>1,'b'=>'x']));
t(fn()=>lib('w',['a'=>1,'b'=>2]));
t(fn()=>call_user_func_array('array_map',['callback'=>'f','array'=>['5']]));
t(fn()=>call_user_func_array('strlen',['string'=>5]));
t(fn()=>call_user_func_array('str_repeat',['times'=>'2','string'=>'a']));
t(fn()=>call_user_func_array('round',['num'=>'2.5']));
t(fn()=>call_user_func_array('intdiv',['num2'=>3.0,'num1'=>6]));
t(function(){$g='w';return $g(...['b'=>5,'a'=>6]);});
t(function(){$g=w(...);return $g(...['a'=>6]);});
t(function(){$g=fn(float|string $a,float|null $b=null)=>[$a,$b];return $g(...['b'=>5,'a'=>6]);});
t(function(){$g=[new S,'m'];return $g(...['b'=>5,'a'=>6]);});
t(function(){$g='S::s';return $g(...['y'=>5,'x'=>6]);});
t(fn()=>w(...['b'=>5,'a'=>6]));
t(fn()=>w(b:5,a:6));
t(fn()=>(new S)->m(...['b'=>5,'a'=>6]));
t(fn()=>S::s(...['y'=>5,'x'=>6]));
