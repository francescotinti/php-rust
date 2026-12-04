<?php 
function t(callable $f){static $n=0;echo "#",++$n," ";try{$r=$f();echo "ok ",is_object($r)?get_class($r):json_encode($r),"\n";}catch(\Throwable $e){echo get_class($e),": ",preg_replace('/, called in.*/','',$e->getMessage()),"\n";}}
$GLOBALS['E']=[];
set_error_handler(function($no,$s,$f,$l){$GLOBALS['E'][]="[$no:$s]";return true;});
function e(){$r=implode('',$GLOBALS['E']);$GLOBALS['E']=[];return $r;}

#[\Deprecated("m")] function df($a=1,$b=2){return "df:$a:$b";}
#[\Deprecated] function drec($n){return $n<=0?0:1+drec($n-1);}
#[\Deprecated] function dthrow(){throw new LogicException('body');}
#[\Deprecated] function dargs(){return func_get_args();}
#[\Deprecated] function dref(&$a){$a++;return $a;}
#[\Deprecated] function dnamed(int $a,string ...$r){return [$a,$r];}
#[\Deprecated] function dstat(){static $c=0;return ++$c;}
class DP{ public $log=[];
 #[\Deprecated] function __construct(public int $v=0){}
 #[\Deprecated] function get(){return $this->v;}
 #[\Deprecated] static function mk($v){return new static($v);}
 #[\Deprecated] function __toString(){return "str";}
 #[\Deprecated] function __get($n){return "get:$n";}
 #[\Deprecated] function jsonSerialize(){return 1;}
 #[\Deprecated] function cmp($a,$b){return $a<=>$b;}
 #[\Deprecated] function gen(){yield 1;yield 2;}
 function __destruct(){}
}
class DP2 extends DP{ function get(){return parent::get()+1;} }
class DP3 extends DP{ function __construct(){$this->v=0;} }
class It implements IteratorAggregate{ #[\Deprecated] function getIterator():Iterator{return new ArrayIterator([1,2]);} }
class Cn implements Countable{ #[\Deprecated] function count():int{return 3;} }
class AA implements ArrayAccess{ #[\Deprecated] function offsetGet($o):mixed{return "g$o";} #[\Deprecated] function offsetSet($o,$v):void{} #[\Deprecated] function offsetExists($o):bool{return true;} #[\Deprecated] function offsetUnset($o):void{} }
t(fn()=>[df(),e()]);
t(fn()=>[drec(2),e()]);
t(function(){try{dthrow();}catch(LogicException $x){return [$x->getMessage(),e()];}});
t(fn()=>[dargs(1,2),call_user_func_array('dargs',[4,5]),e()]);
t(function(){$x=1;$r=[dref($x),$x];$a=[&$x];$r[]=call_user_func_array('dref',$a);$r[]=$x;return [$r,e()];});
t(fn()=>[dnamed(a:1,k:'v'),call_user_func_array('dnamed',['a'=>2,'z'=>'w']),e()]);
t(fn()=>[dnamed(...['a'=>1,'k'=>'v']),e()]);
t(function(){try{dnamed(a:'x');}catch(TypeError $x){return ['TE',e()];}});
t(function(){try{dnamed(b:'x');}catch(Throwable $x){return [get_class($x),$x->getMessage(),e()];}});
t(function(){try{df(1,2,c:3);}catch(Throwable $x){return [get_class($x),$x->getMessage(),e()];}});
t(function(){try{call_user_func_array('df',['zz'=>3]);}catch(Throwable $x){return [get_class($x),$x->getMessage(),e()];}});
t(fn()=>[dstat(),dstat(),dstat(),e()]);
t(function(){$o=new DP(3);$a=e();return [$a,$o->get(),e()];});
t(function(){$o=new DP2(3);$a=e();return [$a,$o->get(),e()];});
t(function(){$o=new DP3();$a=e();return [$a,$o->get(),e()];});
t(function(){$o=DP::mk(4);return [$o->v,e()];});
t(function(){$o=DP2::mk(4);return [get_class($o),e()];});
t(function(){$o=new DP3;e();$a=[3,1,2];usort($a,[$o,'cmp']);return [$a,e()];});
t(function(){$o=new DP3;e();return [array_map([$o,'get'],[]),array_map([$o,'cmp'],[1],[2]),e()];});
t(function(){$o=new DP3;e();$r=[];foreach($o->gen() as $v)$r[]=$v;return [$r,e()];});
t(function(){$o=new DP3;e();$g=$o->gen();$a=e();$g->current();return [$a,e()];});
t(function(){$r=[];foreach(new It as $v)$r[]=$v;return [$r,e()];});
t(fn()=>[iterator_to_array(new It),e()]);
t(fn()=>[count(new Cn),e()]);
t(function(){$a=new AA;$r=[$a[1],isset($a[2]),e()];$a[3]=1;unset($a[4]);$r[]=e();return $r;});
t(function(){$f=df(...);$a=e();$r=[$f(),$f(...['b'=>1])];return [$a,$r,e()];},);
t(function(){$f=(new DP3)->get(...);$a=e();return [$a,$f(),e()];});
t(function(){$f=new ReflectionFunction('df');return [$f->invoke(3),$f->isDeprecated(),e()];});
t(function(){$f=new ReflectionMethod('DP3','get');return [$f->invoke(new DP3),$f->isDeprecated(),e()];});
t(function(){$c=new ReflectionClass('DP');$o=$c->newInstance(8);return [$o->v,e()];});
t(function(){$c=new ReflectionClass('DP');$o=$c->newInstanceArgs([9]);return [$o->v,e()];});
t(function(){$f=new Fiber(function(){$x=df(5);Fiber::suspend($x);return df(6);});$a=$f->start();$b=e();$f->resume();return [$a,$b,$f->getReturn(),e()];});
t(function(){$r=[];register_shutdown_function(function(){});spl_autoload_register(function($c){});return [is_callable('df'),function_exists('df'),e()];});
t(function(){$a=['x'=>1];array_walk($a,#[\Deprecated] function(&$v,$k){$v=2;});return [$a,e()];});
t(function(){$r=preg_replace_callback('/a/','df','aXa');return [$r,e()];});
t(function(){$r=array_filter([1,2],'dargs');return [$r,e()];});
t(function(){$r=[];$r[]=@df();$r[]=e();return $r;});
t(function(){$o=new DP3;e();$m='get';$r=[$o->$m(),[$o,'get'](),'DP::mk'(1)->v,(clone $o)->get(),e()];return $r;});
t(function(){$o=new DP3;e();$r=[$o?->get(),e()];return $r;});
t(function(){$x=match(true){default=>df(9)};return [$x,e()];});
t(function(){$s="v=_";return [static fn()=>df(7),e()][0]().e();});
t(fn()=>e());

