<?php 
function t(callable $f){static $n=0;echo "#",++$n," ";try{$r=$f();echo "ok ",is_object($r)?get_class($r):json_encode($r),"\n";}catch(\Throwable $e){echo get_class($e),": ",preg_replace('/, called in.*/','',$e->getMessage()),"\n";}}
$GLOBALS['E']=[];$GLOBALS['MODE']=0;
set_error_handler(function($no,$s,$f,$l){ if($GLOBALS['MODE']===1&&$no===E_USER_DEPRECATED){throw new ErrorException("H:$s",0,$no);} if($GLOBALS['MODE']===2&&$no===E_USER_DEPRECATED){$GLOBALS['E'][]='re:'.dep(100);return true;} $GLOBALS['E'][]="[$no:$s]";return true;});
function e(){$r=implode('',$GLOBALS['E']);$GLOBALS['E']=[];return $r;}
function mode($m){$GLOBALS['MODE']=$m;}

#[\Deprecated("x")] function dep($a=1){return "dep$a";}
#[\Deprecated] function depg($a=1){yield $a;yield $a+1;}
#[\Deprecated] function &depr(array &$a){return $a[0];}
function plain($a){return "p$a";}
class D{ public $v=[]; public static $log=[];
 #[\Deprecated] function __construct($a=0){$this->v[]=$a;}
 #[\Deprecated] function m($a=1){return "m$a";}
 #[\Deprecated] static function s($a=1){return "s$a";}
 #[\Deprecated] function chain(){return $this;}
 function ok(){return "ok";}
 function __destruct(){self::$log[]='d';}
}
class Arg{ function __construct(public $n){} function __destruct(){D::$log[]='arg'.$this->n;} }
function st(){$a=1;$b=2;$c=[$a,$b,$a+$b*3];return $c;}
t(function(){mode(1);try{$x=[1,plain(2),dep(3),4];}catch(ErrorException $e){$x=$e->getMessage();}mode(0);return [$x,st(),plain(5).dep(6),e()];});
t(function(){mode(1);try{$x="a".plain(1).dep(2)."z";}catch(ErrorException $e){$x=$e->getMessage();}mode(0);return [$x,st(),e()];});
t(function(){mode(1);try{$x=plain(dep(plain(1)));}catch(ErrorException $e){$x=$e->getMessage();}mode(0);return [$x,st(),e()];});
t(function(){mode(1);$r=[];for($i=0;$i<3;$i++){try{$r[]=plain($i).dep($i);}catch(ErrorException $e){$r[]="c$i";}}mode(0);return [$r,st(),dep(),e()];});
t(function(){mode(1);try{$o=new D(1);$x='made';}catch(ErrorException $e){$x=$e->getMessage();}mode(0);return [$x,isset($o),e()];});
t(function(){mode(0);$o=new D(1);e();mode(1);try{$x=$o->chain()->ok();}catch(ErrorException $e){$x=$e->getMessage();}try{$y=$o->ok().$o->m(2);}catch(ErrorException $e){$y=$e->getMessage();}mode(0);return [$x,$y,st(),$o->ok()];});
t(function(){mode(1);try{$x=D::s(plain(1));}catch(ErrorException $e){$x=$e->getMessage();}mode(0);return [$x,st(),D::s(2),e()];});
t(function(){mode(1);try{$x=call_user_func_array('dep',['a'=>5]);}catch(ErrorException $e){$x=$e->getMessage();}mode(0);return [$x,st(),call_user_func_array('dep',['a'=>6]),e()];});
t(function(){mode(1);try{$x=array_map('dep',[1,2]);}catch(ErrorException $e){$x=$e->getMessage();}mode(0);return [$x,st(),array_map('dep',[1,2]),e()];});
t(function(){mode(1);$a=[3,1,2];try{usort($a,[new class{ #[\Deprecated] function c($x,$y){return $x<=>$y;} },'c']);$x='sorted';}catch(ErrorException $e){$x=$e->getMessage();}mode(0);sort($a);return [$x,$a,st(),e()];});
t(function(){mode(1);try{$g=depg(1);$x='gen';}catch(ErrorException $e){$x=$e->getMessage();}mode(0);$g=depg(5);return [$x,iterator_to_array($g),st(),e()];});
t(function(){mode(1);$g=(function(){try{yield dep(1);}catch(ErrorException $e){yield 'caught';}yield plain(2);})();$r=[];foreach($g as $v)$r[]=$v;mode(0);return [$r,st(),e()];});
t(function(){mode(1);$g=(function(){yield 1;yield dep(1);yield 3;})();$r=[];try{foreach($g as $v)$r[]=$v;}catch(ErrorException $e){$r[]='out';}mode(0);return [$r,$g->valid(),st(),e()];});
t(function(){mode(1);$f=new Fiber(function(){try{$x=dep(1);}catch(ErrorException $e){$x='fc';}$y=Fiber::suspend($x);return $y.plain(1);});$a=$f->start();$f->resume('r');mode(0);return [$a,$f->getReturn(),st(),e()];});
t(function(){mode(1);try{try{$x=dep(1);}finally{$z=plain('f');}}catch(ErrorException $e){$x='c';}mode(0);return [$x,$z,st(),e()];});
t(function(){mode(1);$x=(function(){try{return dep(1);}catch(ErrorException $e){return 'c';}finally{mode(0);}})();return [$x,dep(2),st(),e()];});
t(function(){mode(1);D::$log=[];try{$x=dep(new Arg(1));}catch(ErrorException $e){$x='c';}mode(0);$l=D::$log;return [$x,$l,st(),e()];});
t(function(){mode(1);D::$log=[];try{$x=plain(new Arg(1)).dep(new Arg(2));}catch(ErrorException $e){$x='c';}mode(0);$l=D::$log;return [$x,$l,e()];});
t(function(){mode(1);$a=[5];try{$r=&depr($a);$r=9;$x='ref';}catch(ErrorException $e){$x='c';}mode(0);return [$x,$a,st(),e()];});
t(function(){mode(1);$x=[];try{$x['k']=dep(1);}catch(ErrorException $e){}try{$x[plain(1)][dep(2)]=3;}catch(ErrorException $e){}try{$x[]=[plain(2)=>dep(2)];}catch(ErrorException $e){}mode(0);return [$x,st(),e()];});
t(function(){mode(1);$o=new stdClass;try{$o->p=dep(1);}catch(ErrorException $e){}try{$o->{plain(1)}=dep(1);}catch(ErrorException $e){}try{$o->q??=dep(1);}catch(ErrorException $e){}mode(0);return [$o,st(),e()];});
t(function(){mode(1);try{$x=match(dep(1)){'dep1'=>1,default=>2};}catch(ErrorException $e){$x='c';}try{$y=dep(1)?:plain(2);}catch(ErrorException $e){$y='c';}try{[$p,$q]=[plain(1),dep(2)];}catch(ErrorException $e){$p='c';}mode(0);return [$x,$y,$p,st(),e()];});
t(function(){mode(1);try{$x=sprintf('%s%s',plain(1),dep(2));}catch(ErrorException $e){$x='c';}try{$y=max(1,strlen(dep(2)),3);}catch(ErrorException $e){$y='c';}try{$z=plain(...[dep(1)]);}catch(ErrorException $e){$z='c';}mode(0);return [$x,$y,$z,st(),e()];});
t(function(){mode(1);try{$x=(static fn()=>plain(1).dep(2))();}catch(ErrorException $e){$x='c';}mode(0);return [$x,st(),e()];});
t(function(){mode(1);$r=[];foreach([1,2,3] as $k=>$v){try{$r[]=dep($v);}catch(ErrorException $e){$r[]="c$v";continue;}}foreach(['a'=>1] as $k=>$v){$r[]=$k;}mode(0);return [$r,st(),e()];});
t(function(){mode(1);$r=[];try{foreach([1,2,3] as $v){$r[]=plain($v);if($v==2)dep();}}catch(ErrorException $e){$r[]='c';}foreach([7,8] as $v){$r[]=$v;}mode(0);return [$r,st(),e()];});
t(function(){mode(2);$x=dep(1);mode(0);return [$x,e()];});
t(function(){mode(2);$x=(new D(1))->m(2);mode(0);return [$x,e()];});
t(function(){mode(0);$x=dep(1);restore_error_handler();ob_start();$y=dep(2);$o=ob_get_clean();set_error_handler(function($no,$s){$GLOBALS['E'][]="[$no:$s]";return true;});return [$x,$y,preg_replace('/ in .* on line \d+/','',trim($o)),e()];});
t(function(){$old=error_reporting(E_ALL&~E_USER_DEPRECATED);$x=dep(1);error_reporting($old);return [$x,e()];});
t(function(){$old=error_reporting(0);$x=dep(1).(new D(2))->m(3);error_reporting($old);return [$x,e()];});
t(function(){set_error_handler(fn()=>false,E_USER_DEPRECATED);ob_start();$x=dep(1);$o=ob_get_clean();restore_error_handler();return [$x,preg_replace('/ in .* on line \d+/','',trim($o)),e()];});
t(function(){set_error_handler(function($n,$s){$GLOBALS['E'][]='only-warn';return true;},E_WARNING);ob_start();$x=dep(1);$o=ob_get_clean();restore_error_handler();return [$x,preg_replace('/ in .* on line \d+/','',trim($o)),e()];});
t(function(){mode(0);return [st(),dep(1),D::s(),e()];});

