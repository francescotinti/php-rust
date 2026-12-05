<?php 
function t(callable $f){static $n=0;$n++;echo "#$n ";try{$r=$f();echo "ok ",is_object($r)?get_class($r):json_encode($r),"\n";}catch(\Throwable $e){echo get_class($e),": ",$e->getMessage(),"\n";}}
function tl(callable $f){static $n=500;$n++;try{$r=$f();echo "#$n ok ",json_encode($r),"\n";}catch(\Throwable $e){echo "#$n ",get_class($e),": ",$e->getMessage(),"\n#{$n}L ",$e->getLine(),"\n#{$n}F ",basename($e->getFile()),"\n#{$n}T ",count($e->getTrace()),"\n#{$n}s ",str_replace("\n"," | ",preg_replace('~/\S*/~','',$e->getTraceAsString())),"\n";}}

function g3($a,$b,$c){echo "[g3body]";yield 1;}
function g1($a){yield $a;}
function g5($a,$b,$c,$d,$e){yield 1;}
class GK{function gm($a,$b,$c){yield 1;} static function gs($a,$b,$c){yield 1;} function __invoke($a,$b,$c){yield 1;}}
tl(function(){$a=[3,1,2];usort($a,'g3');return $a;});
tl(function(){$a=[3,1,2];usort($a,[new GK,'gm']);return $a;});
tl(function(){$a=[3,1,2];uasort($a,'GK::gs');return $a;});
tl(function(){$a=[3,1,2];uksort($a,new GK);return $a;});
tl(fn()=>array_filter([1,2],'g3'));
tl(fn()=>count(array_filter([1,2],'g1')));
tl(fn()=>array_walk($GLOBALS['argv'],'g5'));
tl(function(){$a=[1,2];return array_walk($a,'g5');});
tl(function(){$a=[1,2];return array_walk($a,'g3');});
tl(fn()=>array_reduce([1,2],'g3',0));
tl(fn()=>get_class(array_reduce([1,2],fn($c,$i)=>g1($i),0)));
tl(fn()=>preg_replace_callback('/a/','g3','aaa'));
tl(fn()=>array_map('g3',[1],[2]));
tl(fn()=>count(array_map('g3',[1],[2],[3])));
tl(fn()=>iterator_apply(new ArrayIterator([1,2]),'g3',[1]));
tl(fn()=>call_user_func('g3',1,2));
tl(fn()=>get_class(call_user_func('g3',1,2,3)));
tl(fn()=>call_user_func_array([new GK,'gm'],[1]));
tl(fn()=>call_user_func_array('GK::gs',['c'=>1,'a'=>2]));
tl(fn()=>call_user_func_array(new GK,['a'=>2]));
tl(fn()=>(new ReflectionFunction('g3'))->invoke(1));
tl(fn()=>(new ReflectionMethod('GK','gm'))->invoke(new GK,1));
tl(fn()=>(new ReflectionMethod('GK','gs'))->invokeArgs(null,[1,2]));
tl(function(){$f=new Fiber('g3');$f->start(1);return 'started';});
tl(function(){$f=new Fiber('g3');$r=$f->start(1,2,3);return [get_class($f->getReturn())];});
tl(function(){set_error_handler('g5');$r=@$undef1;restore_error_handler();return $r;});
tl(function(){set_error_handler('g5');echo $undef2;restore_error_handler();return 'after';});
tl(function(){restore_error_handler();set_error_handler('g3');$x=[]['k'];restore_error_handler();return 'after2';});
tl(function(){set_exception_handler('g3');restore_exception_handler();return 1;});
tl(function(){spl_autoload_register('g3');$r=class_exists('NopeClass1');spl_autoload_unregister('g3');return $r;});
tl(function(){spl_autoload_register('g1');$r=class_exists('NopeClass2');spl_autoload_unregister('g1');return $r;});
tl(function(){ob_start('g3');echo "x";$r=ob_get_clean();return $r;});
tl(function(){ob_start('g3');echo "y";ob_end_flush();return 'flushed';});
tl(function(){$g=(function(){yield from g3(1);})();foreach($g as $v){}return 'done';});
tl(function(){$g=(function(){$x=yield 1;yield g3($x);})();$g->current();return $g->send(5);});
tl(function(){$it=new CallbackFilterIterator(new ArrayIterator([1,2]),'g5');return iterator_to_array($it);});
tl(function(){$a=new ArrayObject([2,1]);$a->uasort('g3');return $a->getArrayCopy();});
tl(function(){return array_map(null,[1],[2]);});
tl(function(){$c=Closure::fromCallable('g3');return $c(1);});
tl(function(){$c=(new GK)->gm(...);return $c(1,2);});
tl(function(){$c=g3(...);return get_class($c(1,2,3));});
tl(function(){register_shutdown_function('g3',1);return 'registered';});

