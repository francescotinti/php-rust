<?php
declare(strict_types=1);
function t(callable $f){static $n=0;echo "#",++$n," ";try{$r=$f();echo "ok ",is_object($r)?get_class($r):var_export($r,true),"\n";}catch(\Throwable $e){echo get_class($e),": ",$e->getMessage(),"\n";}}
function d(...$v){ob_start();foreach($v as $x){if(is_object($x)){echo 'obj:',get_class($x),' ';}else{var_dump($x);}}return trim(preg_replace('/\s+/',' ',ob_get_clean()));}
function g($o,$n){try{if($o instanceof stdClass){return d($o->$n??null);}$x=(function() use($n){return $this->$n;})->call($o);return d($x);}catch(\Throwable $e){return 'E['.get_class($e).':'.$e->getMessage().']';}}
function seq(string $tag,callable $site,array $objs,array $vals,string $n='p'){foreach($vals as $i=>$v){$o=$objs[$i%count($objs)];try{$r=$site($o,$v);echo "@$tag.$i ok=",d($r),' / ',g($o,$n),"\n";}catch(\Throwable $e){echo "@$tag.$i ",get_class($e),': ',$e->getMessage(),' / ',g($o,$n),"\n";}}return 'end';}
class A{}

class Cb{ function __construct(public float|string $p="d", public readonly A|float|null $q=null){}
 function __invoke(float|string $x){return $x;} function __call($n,$a){return $this->real(...$a);} static function __callStatic($n,$a){return self::sreal(...$a);}
 function real(float|string $x){return $x;} static function sreal(float|string $x){return $x;} function m(float|string $x){return $x;} function mr(float|string &$x){return 1;}}
function f1(float|string $x){return $x;}
function fr(float|string &$x){return 1;}
function fi(int $x){return $x;}
t(fn()=>d((new Cb)(5)));
t(fn()=>d((new Cb)->foo(5),Cb::bar(6)));
t(fn()=>d(call_user_func('f1',5),call_user_func_array('f1',[6]),call_user_func_array('f1',['x'=>7])));
t(fn()=>d(call_user_func([new Cb,'m'],5),call_user_func('Cb::sreal',6),call_user_func([new Cb,'zz'],7)));
t(fn()=>d(array_map('f1',[5,"s",6])));
t(fn()=>d(array_map(fn(float|string $x)=>$x,[5]),array_map([Cb::class,'sreal'],[6]),array_map(new Cb,[7])));
t(function(){$a=[3,1,2];usort($a,fn(float|string $x,float|string $y)=>$x<=>$y);return d($a);});
t(function(){$a=[3,1,2];array_walk($a,function(float|string &$v,$k){});return d($a);});
t(function(){$a=[3,1,2];array_walk($a,function(float|string $v,$k){});return d($a);});
t(fn()=>d(array_filter([5,6],fn(float|string $x)=>$x>5),array_reduce([1,2],fn(float|string $c,float|string $x)=>$c+$x,0)));
t(fn()=>d((new ReflectionFunction('f1'))->invoke(5),(new ReflectionFunction('f1'))->invokeArgs([6]),(new ReflectionMethod('Cb','m'))->invoke(new Cb,7)));
t(function(){$o=(new ReflectionClass('Cb'))->newInstance(5,6);$p=(new ReflectionClass('Cb'))->newInstanceArgs(['p'=>7,'q'=>8]);return d($o->p,$o->q,$p->p,$p->q);});
t(function(){$o=new Cb;(new ReflectionProperty('Cb','p'))->setValue($o,5);return d($o->p);});
t(function(){$o=new Cb;try{(new ReflectionProperty('Cb','q'))->setValue($o,5);$r='ok';}catch(\Throwable $e){$r=get_class($e).':'.$e->getMessage();}return $r.d($o->q);});
t(function(){$c=new Cb;$f=$c->m(...);$g=f1(...);$h=Closure::fromCallable('f1');$i=Cb::sreal(...);return d($f(5),$g(6),$h(7),$i(9));});
t(function(){$o=new class(5){function __construct(public float|string $p){}};return d($o->p);});
t(function(){$c=new Cb;return d($c->__invoke(5),is_callable($c));});
t(function(){$v=5;try{call_user_func('fr',$v);$r='ok';}catch(\Throwable $e){$r=get_class($e);}return $r.d($v);});
t(function(){$v=5;try{call_user_func_array('fr',[&$v]);$r='ok';}catch(\Throwable $e){$r=get_class($e);}return $r.d($v);});
t(function(){$c=new Cb;try{$c->mr($c->p);$r='ok';}catch(\Throwable $e){$r=get_class($e);}return $r.d($c->p);});
t(fn()=>d(array_map('fi',["5"])));
t(function(){try{$r=d(call_user_func('fi',"5"));}catch(\Throwable $e){$r=get_class($e);}return $r;});
t(function(){$it=new CallbackFilterIterator(new ArrayIterator([5,6]),fn(float|string $v)=>is_float($v));return d(iterator_to_array($it));});
t(function(){$r=[];foreach([5,"s",6] as $v){$r[]=d((new Cb)->foo($v));}return implode(',',$r);});
t(function(){$f=function(float|string $x){return $this->p=$x;};$c=new Cb;$b=Closure::bind($f,$c,Cb::class);return d($b(5),$c->p);});
t(function(){$c=new Cb;$f=function($v){$this->p=$v;return $this->p;};$r=[];foreach([5,"s",6] as $v){$r[]=d($f->call($c,$v));}return implode(',',$r);});
