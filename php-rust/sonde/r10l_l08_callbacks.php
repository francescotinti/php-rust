<?php declare(strict_types=1);
function t(callable $f){static $n=0;echo "#",++$n," ";try{$r=$f();echo "ok ",is_object($r)?get_class($r):json_encode($r),"\n";}catch(\Throwable $e){echo get_class($e),": ",preg_replace('/, called in.*/','',$e->getMessage()),"\n";}}
$GLOBALS['E']=[];
set_error_handler(function($no,$s,$f,$l){$GLOBALS['E'][]="[$no:$s]";return true;});
function e(){$r=implode('',$GLOBALS['E']);$GLOBALS['E']=[];return $r;}
function f($a,$b=2){return "f:$a:$b";}
function tf(int $a,string $b='d'){return "tf:$a:$b";}
function cu(...$a){return call_user_func_array(...$a);}
class H{ function m($a,$b=2){return "m:$a:$b";} static function s($a,$b=2){return "s:$a:$b";} function run($args){return array_map(fn($x)=>call_user_func_array([$this,'m'],$x),$args);} }
t(fn()=>array_map('f',['x'=>1,'y'=>2]));
t(fn()=>array_map('f',['a'=>1],['b'=>5]));
t(fn()=>array_map(fn($p)=>call_user_func_array('f',$p),[['a'=>1],['b'=>2,'a'=>3],[4,'b'=>5]]));
t(fn()=>array_map(fn($p)=>f(...$p),[['a'=>1],['b'=>2,'a'=>3],[4,'b'=>5]]));
t(fn()=>(new H)->run([['a'=>1],['b'=>2,'a'=>3]]));
t(fn()=>call_user_func_array('call_user_func_array',['f',['b'=>1,'a'=>2]]));
t(fn()=>call_user_func_array('call_user_func_array',['callback'=>'f','args'=>['b'=>1,'a'=>2]]));
t(fn()=>call_user_func_array('call_user_func',['f','a'=>2]));
t(fn()=>call_user_func_array('call_user_func',['callback'=>'f','a'=>2]));
t(fn()=>call_user_func('call_user_func_array','f',['b'=>1,'a'=>2]));
t(fn()=>cu('f',['b'=>1,'a'=>2]));
t(fn()=>cu(...['callback'=>'f','args'=>['a'=>2]]));
t(fn()=>cu(...['args'=>['a'=>2],'callback'=>'f']));
t(fn()=>array_map('call_user_func_array',['f','H::s'],[['a'=>1],['b'=>2,'a'=>3]]));
t(function(){$a=['k'=>1,'j'=>2];array_walk($a,function(&$v,$k,$extra){$v="$k$v$extra";},'!');return $a;});
t(function(){$a=[3,1,2];usort($a,fn($a,$b)=>call_user_func_array(fn($x,$y)=>$x<=>$y,['y'=>$b,'x'=>$a]));return $a;});
t(fn()=>array_filter(['a'=>1,'b'=>2],fn($v,$k)=>call_user_func_array(fn($key,$val)=>$key==='b'&&$val===2,['val'=>$v,'key'=>$k]),ARRAY_FILTER_USE_BOTH));
t(fn()=>array_reduce([['a'=>1],['a'=>2,'b'=>3]],fn($c,$p)=>$c.call_user_func_array('f',$p),''));
t(fn()=>call_user_func_array('tf',['a'=>1,'b'=>'x']));
t(fn()=>call_user_func_array('tf',['a'=>'1']));
t(fn()=>call_user_func_array('tf',['b'=>5,'a'=>1]));
t(fn()=>array_map(fn($p)=>call_user_func_array('tf',$p),[['a'=>1]]));
t(fn()=>array_map('tf',['1','2']));
t(fn()=>array_map('tf',[1],[2]));
t(fn()=>iterator_to_array(new CallbackFilterIterator(new ArrayIterator([1,2,3]),fn($v,$k)=>call_user_func_array(fn($a,$b)=>$a>$b,['b'=>1,'a'=>$v]))));
t(fn()=>preg_replace_callback('/\\d/',fn($m)=>call_user_func_array('f',['b'=>$m[0],'a'=>'n']),'a1b2'));
t(function(){$r=[];register_shutdown_function(function(...$a){echo "shutdown:",json_encode($a),"\n";},...['x'=>1,'y'=>2]);return 1;});
t(function(){spl_autoload_register(function($c){eval("class $c{static function s(\$a,\$b=1){return \"auto:\$a:\$b\";}}");});return call_user_func_array('Auto1::s',['b'=>2,'a'=>1]);});
t(fn()=>call_user_func_array(['Auto2','s'],['a'=>1]));
t(function(){$g='Auto3::s';return $g(...['b'=>2,'a'=>1]);});
t(function(){$f=function($a,$b){return func_get_args();};return call_user_func_array($f->bindTo(null),['a'=>1,'b'=>2]);});
t(function(){$f=function($a,$b=5){static $n=0;$n++;return "$n:$a:$b";};call_user_func_array($f,['a'=>1]);return call_user_func_array($f,['b'=>2,'a'=>1]);});
t(function(){$y=10;$f=function($a) use (&$y){$y+=$a;return $y;};call_user_func_array($f,['a'=>1]);return [$f(...['a'=>2]),$y];});
t(function(){$y=10;$f=fn($a,$b=1)=>$a+$b+$y;return [call_user_func_array($f,['b'=>2,'a'=>1]),$f(...['a'=>5])];});
t(function(){$f=function($a,$b=1){yield $a;yield $b;return 9;};$g=call_user_func_array($f,['b'=>2,'a'=>1]);$r=iterator_to_array($g);return [$r,$g->getReturn()];});
t(function(){$f=function($a,$b=1){$x=yield $a;return "$x:$b";};$g=$f(...['b'=>2,'a'=>1]);$g->current();$g->send('S');return $g->getReturn();});
t(function(){$fb=new Fiber(function($a,$b=1){$x=Fiber::suspend($a);return "$x:$b";});$r=$fb->start(...['b'=>2,'a'=>1]);$fb->resume('R');return [$r,$fb->getReturn()];});
t(fn()=>call_user_func_array('func_get_args',['a'=>1]));
t(fn()=>(function(){return call_user_func_array('func_num_args',[]);})(1,2));
t(fn()=>call_user_func_array('compact',['var_name'=>'x']));
t(function(){$r=call_user_func_array('array_multisort',[[3,1,2]]);return $r;});
