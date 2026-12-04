<?php declare(strict_types=1);
function t(callable $f){static $n=0;echo "#",++$n," ";try{$r=$f();echo "ok ",is_object($r)?get_class($r):json_encode($r),"\n";}catch(\Throwable $e){echo get_class($e),": ",preg_replace('/, called in.*/','',$e->getMessage()),"\n";}}
$GLOBALS['E']=[];
set_error_handler(function($no,$s,$f,$l){$GLOBALS['E'][]="[$no:$s]";return true;});
function e(){$r=implode('',$GLOBALS['E']);$GLOBALS['E']=[];return $r;}
class G{ public $v=1; private $pv='pv';
 function gen($a,$b=2){yield $a;yield $b;yield $this->v;}
 static function sgen($a,...$r){yield $a;yield from $r;}
 function cl(){return function($a,$b='b'){return $this->pv.$a.$b;};}
 function scl(){return static function($a,$b='b'){return isset($this)?'this':'nothis:'.$a.$b;};}
 function arrow(){return fn($a,$b='b')=>$this->pv.$a.$b;}
 function withUse(){$u='U';return function($a,$b='b') use ($u){return $u.$a.$b;};}
 function byRefUse(){$u=0;return [function($a) use (&$u){$u+=$a;return $u;},&$u];}
}
class H2{ private $pv='h2'; }
function g1($a,$b=2){$x=yield $a;yield $x.$b;return 'ret';}
t(fn()=>iterator_to_array(call_user_func_array([new G,'gen'],['b'=>5,'a'=>4]),false));
t(fn()=>iterator_to_array(call_user_func_array('G::sgen',['a'=>1,'k'=>2]),true));
t(fn()=>iterator_to_array(call_user_func_array('G::sgen',[1,2,3,'k'=>4]),true));
t(function(){$g=call_user_func_array('g1',['b'=>'B','a'=>'A']);$a=$g->current();$b=$g->send('S');$g->next();return [$a,$b,$g->getReturn()];});
t(function(){$f='g1';$g=$f(...['b'=>'B','a'=>'A']);$a=$g->current();$b=$g->send('S');$g->next();return [$a,$b,$g->getReturn()];});
t(function(){$g=call_user_func_array('g1',['b'=>'B']);return 'lazy';});
t(function(){$g=call_user_func_array('g1',['zz'=>'B']);return 'lazy';});
t(fn()=>call_user_func_array((new G)->cl(),['b'=>'2','a'=>'1']));
t(fn()=>call_user_func_array((new G)->scl(),['b'=>'2','a'=>'1']));
t(fn()=>call_user_func_array((new G)->arrow(),['b'=>'2','a'=>'1']));
t(fn()=>call_user_func_array((new G)->withUse(),['b'=>'2','a'=>'1']));
t(function(){[$f,$u]=(new G)->byRefUse();call_user_func_array($f,['a'=>5]);$g=$f;$g(...['a'=>2]);return $f(1);});
t(fn()=>call_user_func_array(Closure::bind((new G)->cl(),new H2,H2::class),['a'=>'1']));
t(fn()=>call_user_func_array((new G)->cl()->bindTo(new H2,H2::class),['b'=>'x','a'=>'1']));
t(function(){$c=(new G)->cl()->bindTo(new H2,H2::class);return $c(...['b'=>'x','a'=>'1']);});
t(function(){$c=(new G)->cl();return [$c(...['a'=>1]),$c(...['b'=>2,'a'=>1]),$c->__invoke(...['a'=>3]),call_user_func_array([$c,'__invoke'],['b'=>1,'a'=>4])];});
t(function(){$c=fn($a,$b=1)=>fn($c2,$d=2)=>"$a$b$c2$d";return call_user_func_array(call_user_func_array($c,['b'=>'B','a'=>'A']),['d'=>'D','c2'=>'C']);});
t(function(){$c=function($a,$b=1){return static::class.get_class($this).$a.$b;};return call_user_func_array(Closure::bind($c,new G,G::class),['b'=>3,'a'=>2]);});
t(function(){$c=function($n) use (&$c){return $n?$n+call_user_func_array($c,['n'=>$n-1]):0;};return $c(...['n'=>10]);});
t(function(){$c=function($a,$b=__LINE__,$d=__FUNCTION__,$e=self::class){return [$a,$b>0,str_contains($d,'closure')];};try{return call_user_func_array($c,['a'=>1]);}catch(Error $e){return get_class($e);}});
t(function(){$c=function(int ...$n){return array_sum($n);};return [call_user_func_array($c,['x'=>1,'y'=>2]),$c(...['x'=>1],...[2,3])];});
t(function(){$c=function(){return func_get_args();};return [call_user_func_array($c,[1,2]),$c(...[1,2])];});
t(function(){$c=function(){return 1;};return call_user_func_array($c,['a'=>1]);});
t(function(){$c=function(){return 1;};return $c(...['a'=>1]);});
t(function(){$c=fn()=>1;return [call_user_func_array($c,[1,2,3])];});
t(function(){$c=strrev(...);return [call_user_func_array($c,['string'=>'abc']),$c(...['string'=>'xyz'])];});
t(function(){$c=Closure::fromCallable('g1');$g=call_user_func_array($c,['a'=>1]);return $g->current();});
t(function(){$o=new G;$c=$o->gen(...);return iterator_to_array($c(...['b'=>9,'a'=>8]),false);});
t(function(){$o=new G;$c=[$o,'gen'];return iterator_to_array($c(...['b'=>9,'a'=>8]),false);});
t(function(){$r=[];foreach(call_user_func_array(function($a,$b){yield $a=>$b;yield from call_user_func_array('G::sgen',['a'=>'i','k'=>'j']);},['b'=>2,'a'=>1]) as $k=>$v){$r[]="$k=$v";}return $r;});
t(function(){$f=new Fiber(function(){$g=call_user_func_array('g1',['a'=>Fiber::suspend(1),'b'=>Fiber::suspend(2)]);return [$g->current(),$g->send('x')];});$a=$f->start();$b=$f->resume('A');$f->resume('B');return [$a,$b,$f->getReturn()];});
t(function(){$w=WeakMap::class;$c=function($a){return $a;};$r=new ReflectionFunction($c);return [$r->invoke(1),$r->invokeArgs([2]),$r->getNumberOfParameters()];});
