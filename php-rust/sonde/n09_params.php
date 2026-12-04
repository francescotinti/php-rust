<?php
declare(strict_types=1);
function t(callable $f){static $n=0;echo "#",++$n," ";try{$r=$f();echo "ok ",is_object($r)?get_class($r):var_export($r,true),"\n";}catch(\Throwable $e){echo get_class($e),": ",$e->getMessage(),"\n";}}
function d(...$v){ob_start();foreach($v as $x){if(is_object($x)){echo 'obj:',get_class($x),' ';}else{var_dump($x);}}return trim(preg_replace('/\s+/',' ',ob_get_clean()));}
function g($o,$n){try{if($o instanceof stdClass){return d($o->$n??null);}$x=(function() use($n){return $this->$n;})->call($o);return d($x);}catch(\Throwable $e){return 'E['.get_class($e).':'.$e->getMessage().']';}}
function seq(string $tag,callable $site,array $objs,array $vals,string $n='p'){foreach($vals as $i=>$v){$o=$objs[$i%count($objs)];try{$r=$site($o,$v);echo "@$tag.$i ok=",d($r),' / ',g($o,$n),"\n";}catch(\Throwable $e){echo "@$tag.$i ",get_class($e),': ',$e->getMessage(),' / ',g($o,$n),"\n";}}return 'end';}
class A{}

class B{}
class O{public int $i=1; public float|string $fs="a";
  function __construct(public readonly float|string $pr="d", public A|float|null $paf=null){}
  function m(float|string $x){return $x;} static function sm(float|string ...$xs){return $xs;}}
function f1(float|string $x){return d($x,func_get_args());}
function f2(A|float|null $x){return d($x);}
function f3(float|bool $x){return d($x);}
function f4(float|string ...$xs){return d($xs);}
function f5(float|string $x=5, A|float|null $y=6){return d($x,$y);}
function f6(?float $x){return d($x);}
function f7(float|array $x){return d($x);}
function f8(float|iterable|null $x){return d($x);}
function f9(float|callable $x){return d($x);}
function f10(float|object $x){return d($x);}
function f11(float|A|B $x){return d($x);}
function f12(float|null|false $x){return d($x);}
function f13((A&Countable)|float $x){return d($x);}
function f14(int|float|string $x){return d($x);}
function f15(float|string &$x){return d($x);}
function f16(float|stdClass $x, string $s="z"){return d($x,$s);}
function f17(string|float $a, float|string $b, int $c=0){return d($a,$b,$c);}
t(fn()=>f1(5));
t(fn()=>f2(5));
t(fn()=>f3(5));
t(fn()=>f4(5,"s",6));
t(fn()=>f4(...[5,6],...[7]));
t(fn()=>f5());
t(fn()=>f5(y:7));
t(fn()=>f5(x:8));
t(fn()=>f6(5));
t(fn()=>f7(5));
t(fn()=>f8(5));
t(fn()=>f9(5));
t(fn()=>f10(5));
t(fn()=>f11(5));
t(fn()=>f12(5));
t(fn()=>f13(5));
t(fn()=>f14(5));
t(function(){$v=5;try{$r=f15($v);}catch(\Throwable $e){$r=get_class($e);}return $r.d($v);});
t(fn()=>f16(5));
t(fn()=>f16(s:"q",x:5));
t(fn()=>f17(1,2,3));
t(fn()=>f17(...['b'=>1,'a'=>2]));
t(function(){$o=new O;$r=&$o->i;return f1($r).d($o->i);});
t(function(){$o=new O;return f1($o->i).d($o->i);});
t(function(){$o=new O;try{$x=f15($o->i);}catch(\Throwable $e){$x=get_class($e);}return $x.d($o->i);});
t(function(){$o=new O(5,6);return d($o->pr,$o->paf);});
t(function(){$o=new O(paf:6);return d($o->pr,$o->paf);});
t(function(){$o=new O;return d($o->m(5),O::sm(5,6),$o->m(x:7));});
t(function(){$f=static fn(float|string $x)=>$x;$g=function(A|float|null $x) {return $x;};return d($f(5),$g(6),(fn(float|bool $x)=>$x)(7));});
t(function(){$a=['x'=>5];$r=[];for($i=0;$i<4;$i++){try{$r[]=f1($i%2?"s":$i);}catch(\Throwable $e){$r[]=get_class($e);}}return implode(',',$r);});
t(function(){try{f1(true);}catch(\TypeError $e){$a=$e->getMessage();}try{f2("5");}catch(\TypeError $e){$b=$e->getMessage();}try{f1(null);}catch(\TypeError $e){$c=$e->getMessage();}return preg_replace('/, called in.*/','',"$a|$b|$c");});
t(function(){$o=new O(5);try{$o->__construct(6);}catch(\Throwable $e){return get_class($e).d($o->pr);}return d($o->pr);});
