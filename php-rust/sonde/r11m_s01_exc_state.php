<?php 
function t(callable $f){static $n=0;echo "#",++$n," ";try{$r=$f();echo "ok ",is_object($r)?get_class($r):json_encode($r),"\n";}catch(\Throwable $e){echo get_class($e),": ",preg_replace('/, called in.*/','',$e->getMessage()),"\n";}}
$GLOBALS['E']=[];
set_error_handler(function($no,$s,$f,$l){$GLOBALS['E'][]="[$no:$s]";return true;});
function e(){$r=implode('',$GLOBALS['E']);$GLOBALS['E']=[];return $r;}

class Tr{ static $log=[]; function __construct(public $n){} function __destruct(){self::$log[]="~".$this->n;} }
function f(int $a,string $b='B',Tr ...$r){return "f:$a:$b:".count($r);}
function g($a,$b){return "g:$a:$b";}
function st(){$a=[1,2];$b='x';return [$a[0]+$a[1]*2,$b.'y',max(3,4)];}
class M{ function m(int $a,$b=2){return "m:$a:$b";} function __call($n,$a){throw new RuntimeException("call:$n:".json_encode($a));} static function s(self $x,int ...$n){return count($n);} function __invoke(array $a){return count($a);} }
function L(){$l=Tr::$log;Tr::$log=[];return $l;}
t(function(){try{call_user_func_array('f',['a'=>'x']);}catch(TypeError $e){$m='TE';}return [$m,st()];});
t(function(){try{call_user_func_array('f',['zz'=>1,'a'=>1]);}catch(Throwable $e){$m=get_class($e).':'.$e->getMessage();}return [$m,st()];});
t(function(){try{call_user_func_array('g',['b'=>1]);}catch(Throwable $e){$m=get_class($e).':'.$e->getMessage();}return [$m,st()];});
t(function(){try{call_user_func_array('g',[1,'a'=>1]);}catch(Throwable $e){$m=get_class($e).':'.$e->getMessage();}return [$m,st()];});
t(function(){try{call_user_func_array('g',['b'=>1,2]);}catch(Throwable $e){$m=get_class($e).':'.$e->getMessage();}return [$m,st()];});
t(function(){try{call_user_func_array('g',['a'=>1,'c'=>2]);}catch(Throwable $e){$m=get_class($e).':'.$e->getMessage();}return [$m,st()];});
t(function(){$r=[];for($i=0;$i<4;$i++){try{$r[]=call_user_func_array('f',$i%2?['a'=>$i]:['q'=>$i]);}catch(Throwable $e){$r[]=get_class($e);}}return [$r,st()];});
t(function(){$r=[];foreach([['a'=>1],['b'=>1],['a'=>'x'],[1,'b'=>[]],['a'=>2,'b'=>'z']] as $args){try{$r[]=call_user_func_array([new M,'m'],$args);}catch(Throwable $e){$r[]=get_class($e);}}return [$r,st()];});
t(function(){try{call_user_func_array([new M,'zz'],['a'=>1,'b'=>new Tr(1)]);}catch(RuntimeException $e){$m=$e->getMessage();}return [$m,st()];});
t(function(){L();try{call_user_func_array('M::s',['x'=>new M,'k'=>1,'j'=>'bad']);}catch(TypeError $e){$m='TE';}return [$m,st()];});
t(function(){L();try{call_user_func_array(new M,['a'=>5]);}catch(TypeError $e){$m='TE';}return [$m,st(),call_user_func_array(new M,['a'=>[1,2]])];});
t(function(){$x="a".call_user_func_array('f',['a'=>1])."b";try{$y="a".call_user_func_array('f',['a'=>1,'zz'=>new Tr(2)])."b";}catch(TypeError $e){$y='TE';}return [$x,$y,st()];});
t(function(){$a=[1,call_user_func_array('g',['b'=>2,'a'=>1]),3];try{$b=[1,call_user_func_array('g',['c'=>2]),3];}catch(Error $e){$b='E';}return [$a,$b,st()];});
t(function(){$f=function(){try{return call_user_func_array('g',['c'=>2]);}finally{$GLOBALS['fin']=1;}};try{$f();}catch(Error $e){}return [$GLOBALS['fin'],st()];});
t(function(){$gen=(function(){try{yield call_user_func_array('g',['c'=>2]);}catch(Error $e){yield 'caught';}yield call_user_func_array('g',['b'=>2,'a'=>1]);})();return [iterator_to_array($gen,false),st()];});
t(function(){$r=array_map(function($x){try{return call_user_func_array('f',['a'=>$x]);}catch(TypeError $e){return 'TE';}},[1,'x',2]);return [$r,st()];});
t(function(){$a=[3,1,2];usort($a,function($x,$y){try{call_user_func_array('g',['q'=>1]);}catch(Error $e){}return call_user_func_array(fn($p,$q)=>$p<=>$q,['q'=>$y,'p'=>$x]);});return [$a,st()];});
t(function(){$d=0;$rec=function($n)use(&$rec,&$d){$d++;if($n==0)return call_user_func_array('g',['zz'=>1]);try{return call_user_func_array($rec,['n'=>$n-1]);}finally{$d--;}};try{$rec(20);}catch(Error $e){$m=$e->getMessage();}return [$m,$d,st()];});
t(function(){$rec=function($n,$acc=0)use(&$rec){return $n==0?$acc:call_user_func_array($rec,['acc'=>$acc+$n,'n'=>$n-1]);};return [$rec(300),st()];});
t(function(){$o=new Tr(9);L();call_user_func_array(function(Tr $t,$x=1){return 1;},['t'=>$o]);$a=L();unset($o);return [$a,L()];});
t(function(){L();call_user_func_array(function($t,$x=1){return 1;},['t'=>new Tr(8)]);return L();});
t(function(){L();try{call_user_func_array(function(int $i,$t=null){return 1;},['t'=>new Tr(7),'i'=>'bad']);}catch(TypeError $e){}return L();});
t(function(){L();$args=['t'=>new Tr(6)];call_user_func_array(function($t){return 1;},$args);$a=L();unset($args);return [$a,L()];});
t(function(){L();$k=call_user_func_array(function($t){return $t;},['t'=>new Tr(5)]);$a=L();unset($k);return [$a,L()];});
t(function(){L();$k=call_user_func_array(function(...$t){return 1;},['t'=>new Tr(4),'u'=>new Tr(3)]);return L();});
t(function(){set_error_handler(function($n,$s){throw new ErrorException($s);});try{call_user_func_array(function(&$a,$b){return 1;},['b'=>1,'a'=>5]);$m='nothrow';}catch(ErrorException $e){$m=$e->getMessage();}restore_error_handler();return [$m,st()];});
t(function(){set_error_handler(function($n,$s){throw new ErrorException($s);});try{$x=1;call_user_func_array(function($a,&$b){$b=2;return 1;},['b'=>&$x,'a'=>$undef]);$m='nothrow';}catch(ErrorException $e){$m=$e->getMessage();}restore_error_handler();return [$m,$x,st()];});
t(fn()=>[e(),L()]);

