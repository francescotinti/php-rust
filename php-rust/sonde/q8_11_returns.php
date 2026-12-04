<?php declare(strict_types=1);
function t(callable $f){static $n=0;echo "#",++$n," ";try{$r=$f();echo "ok ",is_object($r)?get_class($r):var_export($r,true),"\n";}catch(\Throwable $e){echo get_class($e),": ",$e->getMessage(),"\n";}}
function d(...$v){ob_start();foreach($v as $x){var_dump($x);}return preg_replace('/\s+/',' ',trim(ob_get_clean()));}
function st($o){return d(get_mangled_object_vars($o));}

class Dz{public $t=false; function __destruct(){echo "[dz]"; if($this->t)throw new RuntimeException("dz");}}
function r1():float|string{return 5;} function r2():float|string{try{return 5;}finally{echo "[fin]";}}
function r3():float|string{try{return 5;}finally{throw new LogicException("fin");}}
function r4($t):float|string{$d=new Dz;$d->t=$t;return 5;} function r5($t):float|string{$d=new Dz;$d->t=$t;return 1.5;}
function &r6():float|string{static $x=5;return $x;} function r7():float|string|null{return 5;} function r8():float|int|string{return 5;}
function r9():float|string{return PHP_INT_MAX;} function r10():true|float{return 1;} function r11():float|array{return 5;}
function r12():?float{return 5;} function r13():float|string{$x=5;$y=&$x;return $x;}
function r14():Generator{$x=yield 1;return 5;} function r15():iterable|float{return 5;}
class RM implements ArrayAccess,IteratorAggregate,Countable{public $d=[1,2];
 function __get($n):float|string{return 5;} function __call($n,$a):float|string{return 6;} static function __callStatic($n,$a):float|string{return 7;}
 function __invoke():float|string{return 8;} function offsetGet($k):float|string{return 9;} function offsetSet($k,$v):void{} function offsetExists($k):bool{return true;} function offsetUnset($k):void{}
 function getIterator():Iterator{return new RI;} function count():int{return 2;} function self():self|float{return 5;} function par():float|string{return $this->d[0];}}
class RI implements Iterator{private $i=0; function current():float|string{return 5;} function key():float|string{return $this->i+10;} function next():void{$this->i++;} function rewind():void{$this->i=0;} function valid():bool{return $this->i<2;}}
class RJ implements JsonSerializable{function jsonSerialize():float|string{return 5;}}
function tr4($f){ob_start();try{$r=$f();}catch(Throwable $e){$r=get_class($e).":".$e->getMessage();}return $r."|".ob_get_clean();}
t(fn()=>tr4(fn()=>d(r1()))); t(fn()=>tr4(fn()=>d(r2()))); t(fn()=>tr4(fn()=>d(r3())));
t(fn()=>tr4(fn()=>d(r4(false)))); t(fn()=>tr4(fn()=>d(r4(true)))); t(fn()=>tr4(fn()=>d(r5(true))));
t(fn()=>tr4(fn()=>d(r6()))); t(fn()=>tr4(fn()=>d(r7()))); t(fn()=>tr4(fn()=>d(r8()))); t(fn()=>tr4(fn()=>d(r9())));
t(fn()=>tr4(fn()=>d(r10()))); t(fn()=>tr4(fn()=>d(r11()))); t(fn()=>tr4(fn()=>d(r12()))); t(fn()=>tr4(fn()=>d(r13())));
t(fn()=>tr4(function(){$g=r14();$g->current();$g->next();return d($g->getReturn());})); t(fn()=>tr4(fn()=>d(r15())));
t(fn()=>tr4(fn()=>d((new RM)->zz))); t(fn()=>tr4(fn()=>d((new RM)->zz(1)))); t(fn()=>tr4(fn()=>d(RM::zz(1)))); t(fn()=>tr4(fn()=>d((new RM)())));
t(fn()=>tr4(fn()=>d((new RM)[0]))); t(fn()=>tr4(fn()=>d((new RM)->self()))); t(fn()=>tr4(fn()=>d((new RM)->par())));
t(fn()=>tr4(function(){$r=[];foreach(new RI as $k=>$v){$r[]=d($k,$v);}return implode(";",$r);}));
t(fn()=>tr4(function(){$r=[];foreach(new RM as $k=>$v){$r[]=d($k,$v);}return implode(";",$r);}));
t(fn()=>tr4(fn()=>d(iterator_to_array(new RI))));
t(fn()=>tr4(fn()=>d(iterator_to_array(new RI,false))));
t(fn()=>tr4(fn()=>json_encode(new RJ)));
t(fn()=>tr4(function(){$a=[3,1,2];usort($a,fn($x,$y):float|string=>$x-$y);return d($a);}));
t(fn()=>tr4(fn()=>d(array_map(fn($x):float|string=>$x,[1,2]))));
t(fn()=>tr4(fn()=>d(array_filter([1,0,2],fn($x):float|bool=>$x))));
t(fn()=>tr4(fn()=>d(array_sum(array_map(fn($x):float|string=>$x,[1,2])))));
t(fn()=>tr4(function(){$f=fn():float|string=>5;return d($f());}));
t(fn()=>tr4(function(){$f=static fn():float|string|null=>5;return d($f());}));
t(fn()=>tr4(function(){[$a,$b]=[r1(),r1()];return d($a+$b,r1()===5.0, r1()==5, (string)r1(), [r1()=>1]);}));
t(fn()=>tr4(function(){$x=r6();$y=&r6();$y="chg";return d($x,r6());}));
