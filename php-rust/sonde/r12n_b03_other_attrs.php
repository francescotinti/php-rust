<?php 
function t(callable $f){static $n=0;echo "#",++$n," ";try{$r=$f();echo "ok ",is_object($r)?get_class($r):var_export($r,true),"\n";}catch(\Throwable $e){echo get_class($e),": ",preg_replace('~ in /\S+ on line \d+~','',$e->getMessage()),"\n";}}
function d(...$v){ob_start();foreach($v as $x){var_dump($x);}return preg_replace('/\s+/',' ',trim(ob_get_clean()));}
function j($v){return json_encode($v);}
function ia($g){return j(iterator_to_array($g,false));}

#[Attribute] class MyA{function __construct(public $x=null){ echo "[MyA ctor]"; }}
#[Attribute(Attribute::TARGET_FUNCTION)] class Boom{function __construct(){ throw new Exception('boom'); }}
#[MyA(1)] function a1($a,$b=2){return j([$a,$b]);}
#[Boom] function a2(int $a){return $a;}
#[Undefined\Attr(UNDEF_CONST)] function a3(&$a){$a++;return $a;}
#[MyA(new MyA(1))] function a4(...$r){return count($r);}
#[\NoDiscard] function a5():int{return 5;}
#[\NoDiscard("why")] function a5b():int{return 6;}
#[MyA] function a6(){yield 1;}
function a7(#[\SensitiveParameter] $p){return $p;}
#[\JetBrains\PhpStorm\Pure] function a8(int|float $a):float{return $a*2;}
#[MyA] function &a9(array &$a){return $a;}
#[MyA] function a10(){static $n=0;return ++$n;}
#[MyA] function a11(){return func_get_args();}
#[deprecatedx] function a12(){return 12;}
#[\Deprecatedx] function a13(){return 13;}
#[MyA\Deprecated] function a14(){return 14;}
class CA implements ArrayAccess,Countable,IteratorAggregate,JsonSerializable{
 #[\ReturnTypeWillChange] function offsetGet($k){return "g$k";}
 #[\ReturnTypeWillChange] function offsetSet($k,$v){echo "[set$k]";}
 #[\ReturnTypeWillChange] function offsetExists($k){return $k!=='no';}
 #[\ReturnTypeWillChange] function offsetUnset($k){echo "[un$k]";}
 #[\ReturnTypeWillChange] function count(){return 7;}
 #[\ReturnTypeWillChange] function getIterator(){yield 'a'=>1;}
 #[\ReturnTypeWillChange] function jsonSerialize(){return ['j'=>1];}
 #[MyA] function __toString(){return 'str';}
 #[MyA] function __get($n){return "get$n";}
 #[MyA] function __call($n,$a){return "call$n".count($a);}
 #[MyA] static function __callStatic($n,$a){return "cs$n".count($a);}
 #[MyA] function __invoke($a=1){return "inv$a";}
 #[MyA] function __construct(public $z=0){}
 #[MyA] function __destruct(){echo "[dtor]";}
 #[MyA] function __clone(){$this->z++;}
 #[MyA] function __set($n,$v){echo "[mset$n]";}
 #[MyA] function __isset($n){return true;}
 #[MyA] function __unset($n){echo "[munset$n]";}
 #[MyA] function __serialize():array{return ['z'=>$this->z];}
 #[MyA] function __unserialize(array $d):void{$this->z=$d['z']+1;}
 #[MyA] static function __set_state($a){return new self(99);}
 #[MyA] function __debugInfo(){return ['dbg'=>1];}
}
class Par{function ov(){return 'p';}} class Chi extends Par{ #[\Override] function ov(){return 'c'.parent::ov();} }
t(fn()=>a1(1));
t(fn()=>a1(b:1,a:2));
t(fn()=>a1(...['b'=>1,'a'=>2]));
t(fn()=>call_user_func_array('a1',['b'=>1,'a'=>2]));
t(fn()=>a2("5"));
t(fn()=>a2("x"));
t(function(){$x=1;return [a3($x),$x];});
t(fn()=>a4(1,2,3));
t(fn()=>a5()+a5b());
t(fn()=>ia(a6()));
t(fn()=>a7('s'));
t(fn()=>a8(2));
t(function(){$a=[1];$r=&a9($a);$r[]=2;return $a;});
t(fn()=>[a10(),a10()]);
t(fn()=>a11(1,2));
t(fn()=>[a12(),a13(),a14()]);
t(function(){$o=new CA;return [$o['x'],isset($o['no']),isset($o['y']),empty($o['y']),count($o),json_encode($o),"$o",$o->nope,$o->meth(1,2),CA::st(1),$o(3)];});
t(function(){$o=new CA;$o['k']=1;unset($o['k']);$o->q=1;unset($o->q);return isset($o->q);});
t(function(){$o=new CA(1);$c=clone $o;return [$c->z,iterator_to_array($o)];});
t(function(){$o=new CA(1);$u=unserialize(serialize($o));return $u->z;});
t(function(){$o=new CA(1);return d($o);});
t(function(){$o=new CA(1);return var_export($o,true);});
t(function(){$o=new CA(1);$o=null;return 'gone';});
t(fn()=>(new Chi)->ov());
t(fn()=>array_map('a8',[1,2]));
t(fn()=>array_map('a1',[1,2],[3,4]));
t(function(){$a=[3,1];usort($a,#[MyA] fn($x,$y)=>$x<=>$y);return $a;});
t(function(){$f=#[MyA] function($a) {return $a*2;};return [$f(2),array_map($f,[1])];});
t(function(){$f=#[MyA] static fn(int ...$a)=>array_sum($a);return $f(1,2,"3");});
t(fn()=>(new ReflectionFunction('a1'))->getAttributes()[0]->newInstance()->x);
t(fn()=>count((new ReflectionFunction('a4'))->getAttributes()));
t(fn()=>(new ReflectionFunction('a2'))->getAttributes()[0]->newInstance());
t(fn()=>(new ReflectionFunction('a12'))->isDeprecated());
t(fn()=>array_map(fn($a)=>$a->getName(),(new ReflectionFunction('a14'))->getAttributes()));
t(function(){$r=0;for($i=0;$i<1000;$i++){$r+=a8($i);}return $r;});
t(function(){$r='';foreach([1,2] as $i){$r.=a1($i,$i);}return $r;});
