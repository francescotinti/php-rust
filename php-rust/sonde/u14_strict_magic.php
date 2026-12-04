<?php declare(strict_types=1);
function t(callable $f){static $n=0;echo "#",++$n," ";try{$r=$f();echo "ok ",is_object($r)?get_class($r):var_export($r,true),"\n";}catch(\Throwable $e){echo get_class($e),": ",$e->getMessage(),"\n";}}
class M{ function __call($n,$a){return $a;} static function __callStatic($n,$a){return $a;} function __get($n){return 5;} public float|string $t;
 function __construct(){unset($this->t);} function typed(float|string $x){return $x;} }
class AA implements ArrayAccess{ function offsetGet(mixed $o):float|string{return 5;} function offsetSet(mixed $o,mixed $v):void{} function offsetExists(mixed $o):bool{return true;} function offsetUnset(mixed $o):void{} }
class It implements IteratorAggregate{ function getIterator():Iterator{return new ArrayIterator([1]);} } class Cn implements Countable{function count():int{return 3;}}
class St{ function __toString():string{return "5";} }
t(fn()=>(new M)->foo(5)); t(fn()=>M::bar(5)); t(fn()=>(new M)->t); t(fn()=>(new AA)[0]); t(fn()=>(new M)->typed(count(new Cn))); t(fn()=>(new M)->typed(new St));
t(fn()=>(new M)->typed((int)"5")); t(fn()=>(new M)->typed(5 <=> 3)); t(fn()=>(new M)->typed(PHP_VERSION_ID > 0 ? 1 : 2)); t(fn()=>(new M)->typed(...[5]));
t(fn()=>(new M)->typed(x:5)); t(fn()=>[new M,'typed'](5)); t(fn()=>(new M)->typed(...)(5)); t(function(){$m='typed';return (new M)->$m(5);}); t(fn()=>(new M)?->typed(5));
t(fn()=>array_map([new M,'typed'],[5])); t(fn()=>(new M)->typed(E_ALL)); t(fn()=>(new M)->typed(true?5:6.0)); t(fn()=>(new M)->typed(null ?? 5)); t(fn()=>(new M)->typed(-5));
