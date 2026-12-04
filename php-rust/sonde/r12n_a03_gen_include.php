<?php 
function t(callable $f){static $n=0;echo "#",++$n," ";try{$r=$f();echo "ok ",is_object($r)?get_class($r):var_export($r,true),"\n";}catch(\Throwable $e){echo get_class($e),": ",$e->getMessage()," @",basename($e->getFile()),":",$e->getLine(),"\n";}}
function d(...$v){ob_start();foreach($v as $x){var_dump($x);}return preg_replace('/\s+/',' ',trim(ob_get_clean()));}
function j($v){return json_encode($v);}

require __DIR__.'/inc_gen.inc';
t(fn()=>ig2(1));
t(fn()=>inc_call_short());
t(fn()=>inc_call_named());
t(fn()=>IncG::s(1));
t(fn()=>(new IncG)->m());
t(fn()=>inc_cufa());
t(function(){try{ig2(1);}catch(Error $e){return basename($e->getFile()).":".$e->getLine();}});
t(function(){try{inc_call_short();}catch(Error $e){return basename($e->getFile()).":".$e->getLine().":".basename($e->getTrace()[0]['file']).":".$e->getTrace()[0]['line'];}});
t(function(){try{inc_cufa();}catch(Error $e){return basename($e->getFile()).":".$e->getLine()."|".$e->getMessage();}});
t(function(){try{inc_call_named();}catch(Error $e){return basename($e->getFile()).":".$e->getLine()."|".$e->getMessage();}});
t(function(){try{call_user_func('ig2',1);}catch(Error $e){return preg_replace('~/\S+/~','',$e->getMessage());}});
t(function(){try{ig2(
  1
 );}catch(Error $e){return $e->getLine();}});
t(function(){try{array_map('ig2',[1]);}catch(Error $e){return preg_replace('~/\S+/~','',$e->getMessage());}});
t(function(){try{(new IncG)->m(...[]);}catch(Error $e){return preg_replace('~/\S+/~','',$e->getMessage());}});
t(function(){try{$c=ig2(...);$c(1);}catch(Error $e){return preg_replace('~/\S+/~','',$e->getMessage()).'@'.$e->getLine();}});
t(function(){try{$c='ig2';$c(1);}catch(Error $e){return preg_replace('~/\S+/~','',$e->getMessage()).'@'.$e->getLine();}});
t(function(){try{ig3();}catch(Error $e){return preg_replace('~/\S+/~','',$e->getMessage());}});
t(function(){try{ig3(1);}catch(Error $e){return preg_replace('~/\S+/~','',$e->getMessage());}});
t(function(){try{ig4(1);}catch(Error $e){return preg_replace('~/\S+/~','',$e->getMessage());}});
t(function(){try{ig4();}catch(Error $e){return preg_replace('~/\S+/~','',$e->getMessage());}});
t(function(){try{IncG::s();}catch(Error $e){return preg_replace('~/\S+/~','',$e->getMessage());}});
t(function(){try{(new IncG)();}catch(Error $e){return preg_replace('~/\S+/~','',$e->getMessage());}});
t(function(){try{$c=function($a,$b){yield 1;};$c(1);}catch(Error $e){return preg_replace('~/\S+/~','',$e->getMessage());}});
t(function(){try{$c=fn($a,$b)=>yield 1;$c(1);}catch(Error $e){return preg_replace('~/\S+/~','',$e->getMessage());}});
t(function(){try{inc_ns_call();}catch(Error $e){return preg_replace('~/\S+/~','',$e->getMessage());}});
t(function(){try{\NsG\ng(1);}catch(Error $e){return preg_replace('~/\S+/~','',$e->getMessage());}});
t(function(){try{new IncCtor(1);}catch(Error $e){return preg_replace('~/\S+/~','',$e->getMessage());}});
t(function(){$e=null;try{ig2(1);}catch(Error $e){} try{return iterator_to_array(ig2(1,2));}finally{}});
t(function(){$n=0;for($i=0;$i<3;$i++){try{ig2($i);}catch(Error $e){$n++;}}return $n;});
t(function(){$r=[];foreach(ig5() as $v)$r[]=$v;return $r;});
