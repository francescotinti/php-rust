<?php
$GLOBALS['L']=[];
set_error_handler(function($no,$s,$f,$l){$GLOBALS['L'][]="E$no:$s@$l";return true;});
function tr($e){return implode(",",array_map(fn($f)=>($f['class']??'').($f['type']??'').$f['function'].':'.($f['line']??'?').'('.count($f['args']??[]).')',$e->getTrace()));}
function t(callable $f){static $n=0;$n++;$GLOBALS['L']=[];$l='-';$tr='-';try{$r=$f();$o="ok ".(is_object($r)?get_class($r):json_encode($r));}catch(\Throwable $e){$o=get_class($e).": ".$e->getMessage();$l=$e->getLine();$tr=tr($e);}
echo "#$n r $o\n#$n l $l\n#$n t $tr\n#$n e ",implode("|",$GLOBALS['L']),"\n";}
#[\Deprecated("dep")] function dr(&$a,$b,$c){}
function r3(int $a,&$b,$c){return 1;}
function rg(&$a,$b){yield 1;}
function rv($a,&...$r){return 1;}
function depth(){return count(debug_backtrace());}
class R{ function m(&$a,int $b,$c){return static::class;} static function s(&$a,$b){return static::class;} function __invoke(&$a,$b){}
  function clo(){return function(&$a,$b){return $this;};} function sc(){return static function(&$a,$b){};}
  static function who(){try{call_user_func_array([static::class,'s'],['a'=>1]);}catch(Error $e){} return static::class;}
  function me(){try{call_user_func_array([$this,'m'],['a'=>1,'b'=>2]);}catch(Error $e){} return [get_class($this),static::class,depth()];}}
class R2 extends R{}
function gen(){try{call_user_func_array('r3',['a'=>1,'b'=>2]);}catch(Throwable $e){yield $e->getMessage();} yield 'after';}
t(fn()=>call_user_func_array('dr',['a'=>1]));
t(fn()=>call_user_func_array('dr',['a'=>1,'b'=>2]));
t(function(){$f='dr';return $f(...['a'=>1]);});
t(fn()=>call_user_func_array([new R2,'m'],['a'=>1,'b'=>'x']));
t(fn()=>call_user_func_array([new R2,'m'],['a'=>1,'b'=>'7']));
t(fn()=>call_user_func_array('R2::s',['a'=>1]));
t(fn()=>call_user_func_array(new R,['a'=>1]));
t(fn()=>call_user_func_array((new R)->clo(),['a'=>1]));
t(fn()=>call_user_func_array((new R)->sc(),['a'=>1]));
t(fn()=>call_user_func_array('rg',['a'=>1]));
t(fn()=>call_user_func_array(rg(...),['a'=>1]));
t(fn()=>call_user_func_array((new R)->m(...),['a'=>1,'b'=>3]));
t(function(){$d0=depth();try{call_user_func_array('r3',['a'=>1,'b'=>2]);}catch(Throwable $e){}return depth()-$d0;});
t(function(){$d0=depth();try{$f='r3';$f(...['a'=>1,'b'=>2]);}catch(Throwable $e){}return depth()-$d0;});
t(function(){$d0=depth();try{call_user_func_array('r3',['a'=>'zz','b'=>2]);}catch(Throwable $e){}return depth()-$d0;});
t(fn()=>call_user_func_array('call_user_func_array',['callback'=>'r3','args'=>['a'=>1,'b'=>2]]));
t(fn()=>array_map(function($x){try{return call_user_func_array('r3',['a'=>$x,'b'=>1]);}catch(Throwable $e){return get_class($e);}},[1,'q']));
t(fn()=>iterator_to_array(gen(),false));
t(fn()=>R2::who());
t(fn()=>(new R2)->me());
t(fn()=>call_user_func_array('rv',['x'=>1]));
t(fn()=>call_user_func_array('rv',['a'=>1,'x'=>1]));
t(fn()=>call_user_func_array('r3',['b'=>1,'c'=>2]));
t(fn()=>call_user_func_array('r3',['b'=>1]));
t(fn()=>call_user_func_array('r3',['c'=>1,'b'=>5]));
t(function(){set_error_handler(function($n,$s){throw new ErrorException($s);});try{return call_user_func_array('r3',['a'=>1,'b'=>2]);}finally{restore_error_handler();}});
t(function(){set_error_handler(function($n,$s){throw new ErrorException($s);});try{return call_user_func_array('dr',['a'=>1]);}finally{restore_error_handler();}});
t(function(){set_error_handler(function($n,$s){static $k=0;$GLOBALS['L'][]="H".(++$k).":$s";if($k<3){try{call_user_func_array('dr',['a'=>1]);}catch(Throwable $e){$GLOBALS['L'][]='in:'.$e->getMessage();}}return true;});try{return call_user_func_array('dr',['a'=>1]);}finally{restore_error_handler();}});
t(function(){$e=null;try{call_user_func_array('r3',['a'=>1,'b'=>2]);}catch(Throwable $e){} return [$e->getTraceAsString()===null, count($e->getTrace()), $e->getTrace()[0]['function'], json_encode($e->getTrace()[0]['args']??null)];});
t(function(){$e=null;try{$f='r3';$f(...['a'=>1,'b'=>2]);}catch(Throwable $e){} return [count($e->getTrace()), $e->getTrace()[0]['function'], json_encode($e->getTrace()[0]['args']??null)];});
t(function(){$e=null;try{call_user_func_array([new R,'m'],['a'=>1,'b'=>2]);}catch(Throwable $e){} return [count($e->getTrace()), $e->getTrace()[0]['function'],$e->getTrace()[0]['class']??'-', json_encode($e->getTrace()[0]['args']??null)];});
