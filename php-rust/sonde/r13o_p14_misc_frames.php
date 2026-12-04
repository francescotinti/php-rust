<?php
function t(callable $f){static $n=0;echo "#",++$n," ";try{$r=$f();echo "ok ",is_object($r)?get_class($r):json_encode($r),"\n";}catch(\Throwable $e){echo get_class($e),": ",$e->getMessage(),"\n";}}
function tl(callable $f){static $n=500;echo "#",++$n," ";try{$r=$f();echo "ok ",is_object($r)?get_class($r):json_encode($r),"\n";}catch(\Throwable $e){echo get_class($e)," L",$e->getLine()," T",count($e->getTrace())," ",implode(">",array_map(fn($x)=>($x['class']??'').($x['type']??'').$x['function'].'@'.($x['line']??'-'),$e->getTrace())),"\n";}}
set_error_handler(function($n,$s,$f,$l){echo "[h$n:$s@$l]";return true;});

class Dt{function __construct(public $n){} function __destruct(){echo "[d{$this->n}]";}}
function fd($a,$b,$c=null){return 1;}
function gd($a,$b){yield 1;}
function ff($a,$b){try{return 1;}finally{echo "[fin]";}}
function fs($a,$b){static $n=0;return ++$n;}
function fdef($a,$b,$c=new Dt('def')){return 1;}
function cnt(){static $n=0;return ++$n;}
function fdd($a,$b=cnt_c,$c=KQ){return 1;}
t(function(){try{fd(new Dt(1));}catch(Error $e){echo "[c]";unset($e);echo "[u]";}return 1;});
t(function(){try{fd(c:new Dt(2),a:new Dt(3));}catch(Error $e){echo "[c]";unset($e);echo "[u]";}return 1;});
t(function(){try{fd(b:new Dt(4));}catch(Error $e){echo "[c]";unset($e);echo "[u]";}return 1;});
t(function(){try{gd(new Dt(5));}catch(Error $e){echo "[c]";unset($e);echo "[u]";}return 1;});
t(function(){try{gd(b:new Dt(6));}catch(Error $e){echo "[c]";unset($e);echo "[u]";}return 1;});
t(function(){try{call_user_func_array('fd',['c'=>new Dt(7),'a'=>1]);}catch(Error $e){echo "[c]";unset($e);echo "[u]";}return 1;});
t(function(){try{$f='gd';$f(...[new Dt(8)]);}catch(Error $e){echo "[c]";unset($e);echo "[u]";}return 1;});
t(function(){$g=gd(new Dt(9),2);echo "[made]";$g=null;echo "[nulled]";return 1;});
t(fn()=>ff(1));
t(fn()=>ff(b:1));
t(fn()=>[fs(1,2),fs(a:1,b:2),fs(...['b'=>1,'a'=>2])]);
t(fn()=>fdef(c:1,a:2));
t(fn()=>fdef(b:2));
t(fn()=>fdef(1));
t(fn()=>fdd(c:1,a:2));
t(fn()=>fdd(a:2));
t(function(){try{fd(c:1,a:2);}catch(Error $e){} try{fd(b:1);}catch(Error $e){} return fd(1,2);});
t(function(){$r=[];for($i=0;$i<3;$i++){try{$r[]=fd(c:$i,a:$i);}catch(Error $e){$r[]='E';} $r[]=fd($i,$i);}return $r;});
t(function(){$g=(function(){try{yield fd(c:1,a:2);}catch(Error $e){yield 'caught';} yield fd(1,2);})();return iterator_to_array($g);});
t(function(){$g=(function(){yield 1; yield gd(1);})();$r=[];try{foreach($g as $v)$r[]=is_object($v)?'G':$v;}catch(Error $e){$r[]='E';}return $r;});
t(function(){$f=new Fiber(function(){try{fd(b:1);}catch(Error $e){Fiber::suspend('s');} return 'done';});$a=$f->start();$f->resume();return [$a,$f->getReturn()];});
t(function(){$f=new Fiber(function(){$x=Fiber::suspend(1);try{return gd($x);}catch(Error $e){return 'E';}});$f->start();$f->resume(5);return $f->getReturn();});
t(fn()=>array_map(function($x){try{return fd(c:$x,a:1);}catch(Error $e){return 'E';}},[1,2]));
t(function(){$a=[3,1,2];usort($a,function($x,$y){try{fd(b:1);}catch(Error $e){} return $x<=>$y;});return $a;});
t(function(){set_error_handler(function(){fd(b:1);});try{echo $undef;}catch(Error $e){restore_error_handler();return get_class($e);}restore_error_handler();return 'no';});
t(function(){spl_autoload_register($al=function($c){try{fd(c:1,a:1);}catch(Error $e){echo "[al]";}});$r=class_exists('Nope1');spl_autoload_unregister($al);return $r;});
t(function(){try{fd(b:1);}catch(Error $e){return [$e->getPrevious(),basename($e->getFile())];}});
t(function(){try{gd(1);}catch(Error $e){return [$e->getPrevious(),basename($e->getFile()),$e->getCode()];}});
t(function(){try{fd(b:1);}catch(Error $e){return preg_replace('~/\S*/~','',$e->getTraceAsString());}});
t(function(){try{gd(1);}catch(Error $e){return preg_replace('~/\S*/~','',$e->getTraceAsString());}});
t(function(){try{call_user_func_array('fd',['b'=>1]);}catch(Error $e){return preg_replace('~/\S*/~','',$e->getTraceAsString());}});
