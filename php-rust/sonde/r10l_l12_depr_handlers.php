<?php declare(strict_types=1);
function t(callable $f){static $n=0;echo "#",++$n," ";try{$r=$f();echo "ok ",is_object($r)?get_class($r):json_encode($r),"\n";}catch(\Throwable $e){echo get_class($e),": ",preg_replace('/, called in.*/','',$e->getMessage()),"\n";}}
$GLOBALS['E']=[];
set_error_handler(function($no,$s,$f,$l){$GLOBALS['E'][]="[$no:$s]";return true;});
function e(){$r=implode('',$GLOBALS['E']);$GLOBALS['E']=[];return $r;}
#[\Deprecated("m")] function df($a=1,$b=2){return "df:$a:$b";}
#[\Deprecated] function dg(){yield 1;yield 2;}
#[\Deprecated] function dby(&$a){$a++;return $a;}
function plain($a){return "p$a";}
#[\Deprecated("m")] function dobj(...$o){return count($o);}
class K{ public $log=[]; #[\Deprecated] function m($a=0){return "m$a";} #[\Deprecated] static function s(){return "s";} #[\Deprecated] function __construct(){$this->log[]='c';} function __destruct(){echo "";}
 function chain(){return $this;} }
class Obj{function __destruct(){$GLOBALS['E'][]='[dtor]';}}
function thrower(){set_error_handler(function($n,$s){throw new ErrorException($s,0,$n);});}
function restore(){restore_error_handler();}
function reent(){set_error_handler(function($n,$s){static $d=0;$GLOBALS['E'][]="[h$d:$s]";if($d<2){$d++;$GLOBALS['E'][]=df(9);$d--;}return true;});}
function none(){set_error_handler(null);}
t(function(){thrower();try{$r=df();}catch(ErrorException $e){$r='caught:'.$e->getMessage().':'.$e->getSeverity();}finally{restore();}return [$r,e()];});
t(function(){thrower();try{$r=1+df(1)+2;}catch(ErrorException $e){$r='caught';}finally{restore();}return [$r,plain(1),e()];});
t(function(){thrower();try{$r=plain(df(1));}catch(ErrorException $e){$r='caught';}finally{restore();}return [$r,plain(plain(2)),e()];});
t(function(){thrower();try{$r=[1,2,dobj(new Obj),4];}catch(ErrorException $e){$r='caught';}finally{restore();}return [$r,e()];});
t(function(){thrower();try{$r=dobj(...[new Obj,new Obj]);}catch(ErrorException $e){$r='caught';}finally{restore();}return [$r,e()];});
t(function(){thrower();try{$r=(new K)->m();}catch(ErrorException $e){$r='caught:'.$e->getMessage();}finally{restore();}return [$r,e()];});
t(function(){thrower();try{$r=K::s();}catch(ErrorException $e){$r='caught:'.$e->getMessage();}finally{restore();}return [$r,e()];});
t(function(){thrower();try{$r=array_map('df',[1,2,3]);}catch(ErrorException $e){$r='caught';}finally{restore();}return [$r,array_map('plain',[1]),e()];});
t(function(){thrower();try{$r=call_user_func_array('df',['b'=>1]);}catch(ErrorException $e){$r='caught';}finally{restore();}return [$r,call_user_func_array('plain',['a'=>1]),e()];});
t(function(){thrower();try{$a=[3,1,2];usort($a,fn($x,$y)=>strcmp(df($x),df($y)));$r=$a;}catch(ErrorException $e){$r='caught';}finally{restore();}return [$r,e()];});
t(function(){thrower();try{$g=dg();$r=iterator_to_array($g);}catch(ErrorException $e){$r='caught';}finally{restore();}return [$r,e()];});
t(function(){thrower();try{$x=1;$r=dby($x);}catch(ErrorException $e){$r='caught';}finally{restore();}return [$r,$x,e()];});
t(function(){thrower();$r=[];foreach([1,2] as $i){try{$r[]=df($i);}catch(ErrorException $e){$r[]="c$i";}}restore();return [$r,e()];});
t(function(){thrower();$r=[];$g=(function(){try{yield df(1);}catch(ErrorException $e){yield 'gc';}yield plain(2);})();foreach($g as $v){$r[]=$v;}restore();return [$r,e()];});
t(function(){thrower();$f=new Fiber(function(){try{return df();}catch(ErrorException $e){return Fiber::suspend('fs').'/'.plain(3);}});$a=$f->start();$f->resume('rs');restore();return [$a,$f->getReturn(),e()];});
t(function(){reent();$r=df(1);restore();return [$r,e()];});
t(function(){set_error_handler(function($n,$s){$GLOBALS['E'][]="[A:$s]";return false;});$r=@df(1);restore();return [$r,e()];});
t(function(){set_error_handler(function($n,$s){$GLOBALS['E'][]="[only-warn]";return true;},E_WARNING);ob_start();$r=df(1);$o=ob_get_clean();restore();return [$r,preg_replace('/ in .*/','',trim($o)),e()];});
t(function(){$old=error_reporting(E_ALL&~E_USER_DEPRECATED);$r=df(1);error_reporting($old);return [$r,e()];});
t(function(){$old=error_reporting(0);$r=df(1);error_reporting($old);return [$r,e(),error_get_last()['message']??null];});
t(function(){set_error_handler(function($n,$s,$f,$l){$GLOBALS['E'][]="[".basename($f).":".($l>0?'L':'0').":".count(debug_backtrace())."]";return true;});$r=df(1);restore();return [$r,e()];});
t(function(){set_error_handler(function($n,$s){$bt=debug_backtrace(DEBUG_BACKTRACE_IGNORE_ARGS);$GLOBALS['E'][]='['.implode(',',array_map(fn($f)=>$f['function'],$bt)).']';return true;});$r=df(1);restore();return [$r,str_replace(__FILE__,'F',e())];});
t(function(){set_error_handler(function($n,$s){$GLOBALS['E'][]=func_num_args();return true;});$r=df(1);restore();return [$r,e()];});
t(function(){thrower();try{$o=new K;$r='made';}catch(ErrorException $e){$r='caught:'.$e->getMessage();}finally{restore();}return [$r,isset($o),e()];});
t(function(){thrower();try{$r=(new K)->chain()->m();}catch(ErrorException $e){$r='caught:'.$e->getMessage();}finally{restore();}return [$r,e()];});
t(function(){set_error_handler(function($n,$s){$GLOBALS['E'][]="[$s]";set_error_handler(function($n,$s){$GLOBALS['E'][]="[second:$s]";return true;});return true;});$r=[df(1),df(2)];restore();restore();return [$r,e()];});
t(function(){set_error_handler(function($n,$s){$GLOBALS['E'][]="[$s]";restore_error_handler();return true;});$r=[df(1),df(2)];return [$r,e()];});
t(function(){$i=0;set_error_handler(function($n,$s) use (&$i){$i++;return true;});for($k=0;$k<50;$k++){df($k);}restore();return [$i,e()];});
t(function(){thrower();$n=0;for($k=0;$k<50;$k++){try{dobj($k,new Obj);}catch(ErrorException $e){$n++;}}restore();return [$n,count($GLOBALS['E']),e()!==''];});
t(fn()=>[plain(5),df(3),e()]);
