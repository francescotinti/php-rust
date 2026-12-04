<?php 
function t(callable $f){static $n=0;echo "#",++$n," ";try{$r=$f();echo "ok ",is_object($r)?get_class($r):var_export($r,true),"\n";}catch(\Throwable $e){echo get_class($e),": ",preg_replace('~ in /\S+ on line \d+~','',$e->getMessage()),"\n";}}
function d(...$v){ob_start();foreach($v as $x){var_dump($x);}return preg_replace('/\s+/',' ',trim(ob_get_clean()));}
function j($v){return json_encode($v);}
function ia($g){return j(iterator_to_array($g,false));}

class M{ public $log=[];
 function __call($n,$a){yield $n;yield from $a;}
 static function __callStatic($n,$a){yield $n;yield count($a);}
 function __get($n){yield $n;}
 function __invoke($a,$b){yield $a+$b;}
 function __isset($n){return true;}
}
class AA implements ArrayAccess, IteratorAggregate{
 function offsetGet($k):mixed{yield $k;yield $k.$k;}
 function offsetSet($k,$v):void{}
 function offsetExists($k):bool{return true;}
 function offsetUnset($k):void{}
 function getIterator():Iterator{yield 1;yield 2;}
}
class It implements IteratorAggregate{function __construct(private $n){} function getIterator():Generator{for($i=0;$i<$this->n;$i++)yield $i;}}
class P{ function g($a,$b=2){yield $a;yield $b;} static function sg($a,...$r){yield $a;yield from $r;} }
class C extends P{ function g($a,$b=3){yield from parent::g($a,$b);} static function sg($a,...$r){yield from parent::sg($a,...$r);} function viaStatic(){return static::sg(1,2);} function viaSelf(){return self::sg(5);} }
function gk($a,$b){yield $a=>$b;}
function gref(array &$a,$b){$a[]=$b;yield count($a);}
function gdef($a,$b=null,$c=[]){yield func_num_args();}
function gv(...$r){yield count($r);}
function gnn(){yield func_num_args();}
t(fn()=>ia((new M)(1,2)));
t(fn()=>ia((new AA)['k']));
t(fn()=>ia(new AA));
t(fn()=>ia(new It(3)));
t(function(){$r=[];foreach(new It(2) as $k=>$v)$r[]="$k$v";return $r;});
t(fn()=>ia((new C)->g(1)));
t(fn()=>ia((new C)->g(1,9)));
t(fn()=>ia(C::sg(1,2,3)));
t(fn()=>ia((new C)->viaStatic()));
t(fn()=>ia((new C)->viaSelf()));
t(fn()=>ia(array_map('gk',[1],[2])[0]));
t(fn()=>array_map(fn($g)=>ia($g),array_map('gdef',[1,2])));
t(fn()=>array_map(fn($g)=>ia($g),array_map('gv',[1,2],[3,4])));
t(fn()=>ia(call_user_func('gk',1,2)));
t(fn()=>ia(call_user_func_array('gk',[1,2])));
t(fn()=>ia(call_user_func_array('gk',['b'=>1,'a'=>2])));
t(fn()=>ia(call_user_func_array(new M,[1,2])));
t(fn()=>ia(call_user_func_array(new M,['b'=>1,'a'=>2])));
t(function(){$a=[1];$g=gref($a,5);$g->current();return $a;});
t(function(){$a=[1];$g=call_user_func_array('gref',[&$a,5]);$g->current();return $a;});
t(fn()=>ia(gdef(1)));
t(fn()=>ia(gdef(1,2,3)));
t(fn()=>ia(gdef(c:1,a:2)));
t(fn()=>ia(gv()));
t(fn()=>ia(gnn(1,2,3)));
t(fn()=>ia((new ReflectionFunction('gk'))->invoke(1,2)));
t(fn()=>ia((new ReflectionFunction('gk'))->invokeArgs([1,2])));
t(fn()=>ia((new ReflectionMethod('P','g'))->invoke(new P,1)));
t(fn()=>ia((new ReflectionMethod('P','sg'))->invoke(null,1,2)));
t(function(){$c=function($a,$b) use(&$c){yield $a;yield $b;};return ia($c(1,2));});
t(function(){$x=5;$c=function($a) use($x){yield $a+$x;};return ia($c(1));});
t(function(){$x=5;$c=fn($a)=>yield $a+$x;return ia($c(1));});
t(function(){$c=Closure::bind(function($a){yield $this->log;yield $a;},new M,M::class);return ia($c(1));});
t(function(){$c=(new P)->g(...);return ia($c(1));});
t(function(){$c=Closure::fromCallable([new P,'g']);return ia($c(1,7));});
t(function(){$c=Closure::fromCallable('P::sg');return ia($c(1,7));});
t(function(){$f=new Fiber(function(){$g=gk(1,2);Fiber::suspend(ia($g));});return $f->start();});
t(function(){$g=(function(){$x=yield from gk(1,2);yield 3;})();return ia($g);});
t(function(){usort($a=[[3],[1]],fn($x,$y)=>$x<=>$y);$r=[];array_walk($a,function($v,$k) use(&$r){$r[]=ia(gk($k,$v));});return $r;});
t(function(){$g=gk(1,2);$g2=gk(...['a'=>3,'b'=>4]);return ia($g).ia($g2);});
t(function(){spl_autoload_register(function($c){eval("class $c{function g(\$a,\$b){yield \$a;}}");});return ia((new AutoG)->g(1,2));});
t(function(){$o=new class{function g($a,$b){yield $b;}};return ia($o->g(1,2));});
t(function(){$m='g';$o=new P;return ia($o->$m(4));});
t(function(){$m='sg';return ia(P::$m(4,5));});
t(function(){$cl='P';return ia($cl::sg(4,5));});
t(function(){return ia(iterator_to_array(new IteratorIterator(gk(1,2))));});
t(function(){$r=[];foreach(gk(1,2) as $k=>$v)$r[]=[$k,$v];return $r;});
