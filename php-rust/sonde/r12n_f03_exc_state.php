<?php 
function t(callable $f){static $n=0;echo "#",++$n," ";try{$r=$f();echo "ok ",is_object($r)?get_class($r):var_export($r,true),"\n";}catch(\Throwable $e){echo get_class($e),": ",preg_replace('~ in /\S+ on line \d+~','',$e->getMessage()),"\n";}}
function d(...$v){ob_start();foreach($v as $x){var_dump($x);}return preg_replace('/\s+/',' ',trim(ob_get_clean()));}
function j($v){return json_encode($v);}
function ia($g){return j(iterator_to_array($g,false));}

function f($a,$b=2){return "f$a$b";}
function g(int $a,&$b,...$r){$b=$a;return count($r);}
function gen($a,$b){yield $a;}
class X{ public $log=[]; function m($a,$b){return $a.$b;} static function s(int $a){return $a;} function __destruct(){echo "[xd]";} }
function tryc($f){try{return $f();}catch(Throwable $e){return get_class($e);}}
t(function(){$r=[];for($i=0;$i<200;$i++){$r[tryc(fn()=>call_user_func_array('f',['zz'=>$i]))]=1;}return [array_keys($r),f(1)];});
t(function(){$r=[];for($i=0;$i<200;$i++){$r[tryc(fn()=>call_user_func_array('f',['a'=>1,'b'=>2,'c'=>3]))]=1;}return [array_keys($r),f(1,b:3)];});
t(function(){$r=[];for($i=0;$i<200;$i++){$r[tryc(fn()=>gen($i))]=1;}return [array_keys($r),ia(gen(1,2))];});
t(function(){$r=[];for($i=0;$i<200;$i++){$r[tryc(fn()=>call_user_func_array('gen',['b'=>$i]))]=1;}return [array_keys($r),ia(gen(1,2))];});
t(function(){$r=[];for($i=0;$i<200;$i++){$r[tryc(fn()=>call_user_func_array('g',['a'=>'x','b'=>1]))]=1;}return array_keys($r);});
t(function(){$r=[];for($i=0;$i<200;$i++){$r[tryc(fn()=>call_user_func_array([new X,'m'],['a'=>1]))]=1;}return array_keys($r);});
t(function(){$r=[];for($i=0;$i<100;$i++){$r[tryc(fn()=>call_user_func_array('X::s',['a'=>'x']))]=1;$r[tryc(fn()=>call_user_func_array('X::s',['q'=>'x']))]=1;}return array_keys($r);});
t(fn()=>[1,tryc(fn()=>[2,call_user_func_array('f',['zz'=>1]),3]),4,f(5)]);
t(fn()=>'a'.tryc(fn()=>'b'.gen(1).'c').'d'.f(1));
t(fn()=>f(tryc(fn()=>f(...['q'=>1])),tryc(fn()=>gen())));
t(function(){$x=[1,2,3];foreach($x as $k=>$v){try{call_user_func_array('f',['zz'=>$v]);}catch(Error $e){$x[$k]=$v*2;}}return $x;});
t(function(){$x=[1,2,3];foreach($x as $k=>&$v){try{gen($v);}catch(Error $e){$v=$v*2;}}unset($v);return $x;});
t(function(){$g=(function(){try{yield gen(1);}catch(Error $e){yield 'c1';}try{yield call_user_func_array('f',['zz'=>1]);}catch(Error $e){yield 'c2';}yield f(1);})();return ia($g);});
t(function(){$g=(function(){$x=yield 1;try{gen($x);}finally{yield 'fin';}})();$g->current();$r=$g->send(5);try{$g->next();}catch(Error $e){return [$r,get_class($e),$g->valid()];}});
t(function(){$f=new Fiber(function(){try{gen(1);}catch(Error $e){Fiber::suspend('s');}return call_user_func_array('f',['b'=>1,'a'=>0]);});$r=$f->start();$f->resume();return [$r,$f->getReturn()];});
t(function(){try{call_user_func_array('f',['zz'=>1]);}catch(Error $e){$t=$e->getTrace();return [count($t)>0,$t[0]['function']];}});
t(function(){try{gen(1);}catch(Error $e){$t=$e->getTrace();return [$t[0]['function'],$t[0]['args']??'noargs',$e->getPrevious()];}});
t(function(){try{(new X)->m(...['a'=>1]);}catch(Error $e){return [$e->getTrace()[0]['function'],$e->getTrace()[0]['class']??null,$e->getTrace()[0]['type']??null];}});
t(function(){try{call_user_func_array('gen',['a'=>1]);}catch(Error $e){return array_column($e->getTrace(),'function');}});
t(function(){try{array_map('gen',[1]);}catch(Error $e){return array_column($e->getTrace(),'function');}});
t(function(){try{gen(1);}catch(Error $e){return array_column($e->getTrace(),'function');}});
t(function(){try{f(...['zz'=>1]);}catch(Error $e){return array_column($e->getTrace(),'function');}});
t(function(){try{call_user_func_array('f',['zz'=>1]);}catch(Error $e){return array_column($e->getTrace(),'function');}});
t(function(){try{call_user_func_array('g',['a'=>'x','b'=>1]);}catch(Error $e){return array_column($e->getTrace(),'function');}});
t(function(){$o=new X;try{call_user_func_array([$o,'m'],['zz'=>1]);}catch(Error $e){}$o=null;return 'after';});
t(function(){try{call_user_func_array([new X,'m'],['zz'=>1]);}catch(Error $e){}return 'after2';});
t(function(){try{(new X)->m(...['zz'=>1]);}catch(Error $e){unset($e);}return 'after3';});
t(function(){$x=5;try{call_user_func_array('g',['a'=>'bad','b'=>&$x]);}catch(TypeError $e){}return $x;});
t(function(){$x=5;try{call_user_func_array('g',['b'=>&$x]);}catch(Error $e){}return $x;});
t(function(){$x=5;try{call_user_func_array('g',['a'=>1,'b'=>&$x,'r'=>'x']);}catch(Error $e){return get_class($e);}return $x;});
t(function(){set_error_handler(function(){throw new ErrorException('conv');});try{$x=1;call_user_func_array('g',['a'=>1,'b'=>$x]);}catch(ErrorException $e){return [$e->getMessage(),f(1)];}finally{restore_error_handler();}});
t(function(){set_error_handler(function(){throw new ErrorException('conv');});try{$x=1;call_user_func_array('g',[1,$x]);}catch(ErrorException $e){return [$e->getMessage(),f(1)];}finally{restore_error_handler();}});
t(function(){set_error_handler(function(){throw new ErrorException('conv');});try{$x=1;call_user_func_array('g',['a'=>1,'b'=>&$x,'k'=>$x]);return 'no';}catch(ErrorException $e){return [$e->getMessage(),f(1)];}finally{restore_error_handler();}});
t(function(){$d=0;$rec=function($n) use(&$rec,&$d){$d++;return $n?call_user_func_array($rec,['n'=>$n-1]):'bottom';};return [$rec(300),$d];});
t(function(){$rec=function($n) use(&$rec){if($n==0)return call_user_func_array('f',['zz'=>1]);return call_user_func_array($rec,['n'=>$n-1]);};try{$rec(50);}catch(Error $e){return [count($e->getTrace())>50,f(1)];}});
