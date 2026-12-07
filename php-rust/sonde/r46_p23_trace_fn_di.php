<?php
class D { function __construct(public $t){} function __destruct(){ echo '~',$this->t; } function m(...$a){ return $this; } static function sthr(...$a){ throw new LogicException('s'); } function __toString(){ return 'D'; } }
class DI implements Iterator { private $i=0; function __construct(private $a,private $t){}
 function current(): mixed { return $this->a[$this->i]; } function key(): mixed { return $this->i; }
 function next(): void { $this->i++; } function rewind(): void { $this->i=0; } function valid(): bool { return $this->i<count($this->a); }
 function __destruct(){ echo '~',$this->t; } }
class DT extends DI { function current(): mixed { throw new LogicException('cur'); } }
function g($a){ foreach($a as $x){ yield $x; } }
function id(...$a){ return $a[0]??null; }
function thr(...$a){ throw new LogicException('l'); }
function tb(...$a){ throw new LogicException('l'); }
function tn($a=null,$b=null){ throw new LogicException('l'); }
function td($a,$b=new D('def')){ throw new LogicException('l'); }
function gd($d){ $l=$d; yield 1; yield 2; }
function gt($d){ $l=$d; yield 1; throw new LogicException('g'); }
class T extends D { function boom(...$a){ throw new LogicException('b'); } }
class S extends D { function __toString(){ throw new LogicException('ts'); } }
class G extends D { function __get($n){ throw new LogicException('get'); } function __set($n,$v){ throw new LogicException('set'); } function __isset($n){ throw new LogicException('isset'); }
 function __call($n,$a){ throw new LogicException('call'); } static function __callStatic($n,$a){ throw new LogicException('cs'); } }
class H extends D { public $p { get { throw new LogicException('hook'); } set { throw new LogicException('hset'); } } }
class K { function __construct(...$a){ throw new LogicException('ctor'); } }
class Cl extends D { function __clone(){ throw new LogicException('clone'); } }
class J extends D implements JsonSerializable { function jsonSerialize(): mixed { throw new LogicException('js'); } }
class Cn extends D implements Countable { function count(): int { throw new LogicException('cnt'); } }
class AA extends D implements ArrayAccess { function offsetGet($k): mixed { throw new LogicException('og'); } function offsetSet($k,$v): void { throw new LogicException('os'); } function offsetExists($k): bool { return true; } function offsetUnset($k): void {} }
class IA extends D implements IteratorAggregate { function getIterator(): Iterator { throw new LogicException('gi'); } }
class Sl extends D { function __serialize(): array { throw new LogicException('ser'); } }
class Inv extends D { function __invoke(...$a){ throw new LogicException('inv'); } }
class XE extends LogicException { function __destruct(){ echo '^',$this->getMessage(); } }
function t($n,$f){ echo "#$n "; try { $r=$f(); } catch(Throwable $x){ $r=get_class($x); } unset($x); $f=null; echo '|',is_object($r)?'obj':var_export($r,true),"\n"; }
$zz=[3,1,2]; $w1=[1,2];
t(1,function(){ global $zz; $w1=[1,2]; try { foreach(new DI([1,2],'i') as $b){ iterator_to_array(new DT([1,2],'dt')); } } catch(Throwable $x){ echo 'C'; $x=null; echo 'n'; } echo 'a'; return 'E'; });
t(2,function(){ global $zz; $w1=[1,2]; try { foreach(new DI([1,2],'i') as $b){ str_repeat(new S('s'), 2); } } catch(Throwable $x){ echo 'C'; $x=null; echo 'n'; } echo 'a'; return 'E'; });
t(3,function(){ global $zz; $w1=[1,2]; try { foreach(new DI([1,2],'i') as $b){ json_encode(new J('j')); } } catch(Throwable $x){ echo 'C'; $x=null; echo 'n'; } echo 'a'; return 'E'; });
t(4,function(){ global $zz; $w1=[1,2]; try { foreach(new DI([1,2],'i') as $b){ serialize(new Sl('sl')); } } catch(Throwable $x){ echo 'C'; $x=null; echo 'n'; } echo 'a'; return 'E'; });
t(5,function(){ global $zz; $w1=[1,2]; try { foreach(new DI([1,2],'i') as $b){ implode(',', [new S('is')]); } } catch(Throwable $x){ echo 'C'; $x=null; echo 'n'; } echo 'a'; return 'E'; });
t(6,function(){ global $zz; $w1=[1,2]; try { foreach(new DI([1,2],'i') as $b){ iterator_count(new DT([1,2],'dc')); } } catch(Throwable $x){ echo 'C'; $x=null; echo 'n'; } echo 'a'; return 'E'; });
t(7,function(){ global $zz; $w1=[1,2]; try { foreach(new DI([1,2],'i') as $b){ strlen(new S('sl')); } } catch(Throwable $x){ echo 'C'; $x=null; echo 'n'; } echo 'a'; return 'E'; });
t(8,function(){ global $zz; $w1=[1,2]; try { foreach(new DI([1,2],'i') as $b){ in_array('x', [new S('ia')]); } } catch(Throwable $x){ echo 'C'; $x=null; echo 'n'; } echo 'a'; return 'E'; });
t(9,function(){ global $zz; $w1=[1,2]; try { foreach(new DI([1,2],'i') as $b){ array_map(fn($o)=>thr(), [new D('am')]); } } catch(Throwable $x){ echo 'C'; $x=null; echo 'n'; } echo 'a'; return 'E'; });
t(10,function(){ global $zz; $w1=[1,2]; try { foreach(new DI([1,2],'i') as $b){ call_user_func('thr', new D('cu')); } } catch(Throwable $x){ echo 'C'; $x=null; echo 'n'; } echo 'a'; return 'E'; });
t(11,function(){ global $zz; $w1=[1,2]; try { foreach(new DI([1,2],'i') as $b){ thr(new D('ua')); } } catch(Throwable $x){ echo 'C'; $x=null; echo 'n'; } echo 'a'; return 'E'; });
t(12,function(){ global $zz; $w1=[1,2]; try { foreach(new DI([1,2],'i') as $b){ (new T('rt'))->boom(new D('ra')); } } catch(Throwable $x){ echo 'C'; $x=null; echo 'n'; } echo 'a'; return 'E'; });
t(13,function(){ global $zz; $w1=[1,2]; try { foreach(new DI([1,2],'i') as $b){ T::sthr(new D('sa')); } } catch(Throwable $x){ echo 'C'; $x=null; echo 'n'; } echo 'a'; return 'E'; });
t(14,function(){ global $zz; $w1=[1,2]; try { foreach(new DI([1,2],'i') as $b){ usort($GLOBALS['zz'], fn($a,$b)=>thr(new D('us'))); } } catch(Throwable $x){ echo 'C'; $x=null; echo 'n'; } echo 'a'; return 'E'; });
t(15,function(){ global $zz; $w1=[1,2]; try { foreach(new DI([1,2],'i') as $b){ array_walk($w1, 'thr', new D('aw')); } } catch(Throwable $x){ echo 'C'; $x=null; echo 'n'; } echo 'a'; return 'E'; });
t(16,function(){ global $zz; $w1=[1,2]; try { foreach(new DI([1,2],'i') as $b){ preg_replace_callback('/a/', fn($m)=>thr(), new S('pc')); } } catch(Throwable $x){ echo 'C'; $x=null; echo 'n'; } echo 'a'; return 'E'; });
t(17,function(){ global $zz; $w1=[1,2]; try { foreach(new DI([1,2],'i') as $b){ sprintf('%s', new S('sp')); } } catch(Throwable $x){ echo 'C'; $x=null; echo 'n'; } echo 'a'; return 'E'; });
t(18,function(){ global $zz; $w1=[1,2]; try { foreach(new DI([1,2],'i') as $b){ trim(new S('tr')); } } catch(Throwable $x){ echo 'C'; $x=null; echo 'n'; } echo 'a'; return 'E'; });
t(19,function(){ global $zz; $w1=[1,2]; try { foreach(new DI([1,2],'i') as $b){ array_sum([new S('as')]) . strval(new S('sv')); } } catch(Throwable $x){ echo 'C'; $x=null; echo 'n'; } echo 'a'; return 'E'; });
t(20,function(){ global $zz; $w1=[1,2]; try { foreach(new DI([1,2],'i') as $b){ new K(new D('ka')); } } catch(Throwable $x){ echo 'C'; $x=null; echo 'n'; } echo 'a'; return 'E'; });
echo "#21 end\n";
