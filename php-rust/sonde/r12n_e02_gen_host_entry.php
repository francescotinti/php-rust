<?php 
function t(callable $f){static $n=0;echo "#",++$n," ";try{$r=$f();echo "ok ",is_object($r)?get_class($r):var_export($r,true),"\n";}catch(\Throwable $e){echo get_class($e),": ",preg_replace('~ in /\S+ on line \d+~','',$e->getMessage()),"\n";}}
function d(...$v){ob_start();foreach($v as $x){var_dump($x);}return preg_replace('/\s+/',' ',trim(ob_get_clean()));}
function j($v){return json_encode($v);}
function ia($g){return j(iterator_to_array($g,false));}

class GC{ public $ran=0; function __construct($a,$b=1){ $this->ran=1; if(false) yield; } }
class GS{ public $d=[]; function __set($n,$v){ $this->d[]=$n; if(false) yield; } function __isset($n){ if(false) yield; return true; } function __unset($n){ if(false) yield; } }
class GA implements ArrayAccess{ public $log=[];
 function offsetGet($k):mixed{return 1;} function offsetSet($k,$v):void{ $this->log[]="set"; } function offsetExists($k):bool{return true;} function offsetUnset($k):void{}
}
class GI{ function __invoke($x,$y=2){yield $x;yield $y;} }
class GT{ static function __set_state($a){ return new self; } function __unserialize(array $d):void{} function __serialize():array{return [];} }
function eh($n,$s){ echo "[eh]"; if(false) yield; }
function cb1($m){ yield $m; }
function cmp($a,$b){ yield 0; }
function wk($v,$k,$u=null){ yield 1; }
function gp(int ...$n){ yield array_sum($n); }
t(function(){$o=new GC(1);return $o->ran;});
t(function(){$o=new GC();return $o->ran;});
t(function(){$o=new GC(...['a'=>1]);return $o->ran;});
t(function(){$o=new GC(...['b'=>1]);return $o->ran;});
t(function(){$o=(new ReflectionClass('GC'))->newInstance(1);return $o->ran;});
t(function(){$o=new GS;$o->x=1;return $o->d;});
t(function(){$o=new GS;unset($o->x);return isset($o->y);});
t(function(){$g=array_map('cb1',[1,2]);return [get_class($g[0]),ia($g[1])];});
t(function(){$g=array_map(new GI,[1,2]);return [ia($g[0]),ia($g[1])];});
t(function(){$g=array_map(new GI,[1],[5]);return ia($g[0]);});
t(function(){$a=[1,2];$r=array_walk($a,'wk');return [$r,$a];});
t(function(){$a=[1,2];$r=array_walk($a,'wk',5);return [$r,$a];});
t(function(){$r=array_filter([1,2],'cb1');return count($r);});
t(function(){$r=array_reduce([1,2],fn($c,$i)=>yield $c,0);return get_class($r);});
t(function(){$r=call_user_func('cb1',1);return ia($r);});
t(function(){$r=call_user_func(new GI,1);return ia($r);});
t(function(){$r=call_user_func_array(new GI,[1,2]);return ia($r);});
t(function(){$r=call_user_func_array(new GI,['y'=>1,'x'=>2]);return ia($r);});
t(function(){$r=call_user_func_array(new GI,['y'=>1]);return ia($r);});
t(function(){$r=call_user_func_array([new GI,'__invoke'],[]);return ia($r);});
t(function(){$r=(new GI)(...[]);return ia($r);});
t(function(){$r=array_map(new GI,[]);return $r;});
t(function(){$f=new GI;return ia($f(1));});
t(function(){$f=(new GI)(...);return ia($f(1));});
t(function(){$f=(new GI)(...);return ia($f());});
t(function(){$f=Closure::fromCallable(new GI);return ia($f(4,5));});
t(function(){set_error_handler('eh');echo $u1;restore_error_handler();return 1;});
t(function(){$r=preg_replace_callback('/a/',fn($m)=>'b','aa');return $r;});
t(function(){$g=gp(1,2,3);return ia($g);});
t(function(){$g=gp();return ia($g);});
t(function(){$g=gp(...[1,2]);return ia($g);});
t(function(){$g=call_user_func_array('gp',[1,2]);return ia($g);});
t(function(){$it=new CallbackFilterIterator(new ArrayIterator([1,2]),function($v,$k,$it){yield 1;});return count(iterator_to_array($it));});
t(function(){$a=new ArrayIterator([3,1]);$a->uasort(function($x,$y){return $x<=>$y;});return $a->getArrayCopy();});
t(function(){$o=unserialize(serialize(new GT));return get_class($o);});
t(function(){spl_autoload_register($f=function($c){if($c==='ZZ1'){eval('class ZZ1{}');} if(false) yield;});$r=class_exists('ZZ1');spl_autoload_unregister($f);return $r;});
t(function(){$c=function($a,$b){yield $a;};$b=Closure::bind($c,new GI,GI::class);return ia($b(1,2));});
t(function(){$c=function($a,$b){yield $a;};return $c->call(new GI,1);});
t(function(){$c=function($a,$b){yield $a;};return ia($c->call(new GI,1,2));});
t(function(){$c=function($a,$b){yield $a;};return ia($c->bindTo(null)->__invoke(1,2));});
t(function(){$c=function($a,$b){yield $a;};return $c->__invoke(1);});
t(function(){$c=function($a,$b){yield $a;};return ia(call_user_func([$c,'__invoke'],3,4));});
t(function(){$c=function($a,$b){yield $a;};return call_user_func([$c,'__invoke'],3);});
t(function(){$m=new ReflectionMethod('GI','__invoke');return ia($m->invoke(new GI,1));});
t(function(){$m=new ReflectionMethod('GI','__invoke');return $m->invoke(new GI);});
t(function(){$g=(function(){ $inner=yield from (new GI)(1); yield 9; })();return ia($g);});
t(function(){ob_start(function($buf){ return strtoupper($buf); });echo "x";return ob_get_clean();});
