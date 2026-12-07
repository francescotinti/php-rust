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
t(1,function(){ try { foreach(new DI([1],'o') as $b){ foreach(g([1,2]) as $c){ try { array_map(function($o){ thr(); }, [new D('t')]); } finally { echo 'F'; } } } } catch(Throwable $x){ echo 'C'; } echo 'a'; return 'E'; });
t(2,function(){ try { foreach(new DI([1],'o') as $b){ foreach(g([1,2]) as $c){ try { call_user_func('thr', new D('t')); } finally { echo 'F'; } } } } catch(Throwable $x){ echo 'C'; } echo 'a'; return 'E'; });
t(3,function(){ try { foreach(new DI([1],'o') as $b){ foreach(g([1,2]) as $c){ try { call_user_func_array([new T('t'),'boom'], [new D('a')]); } finally { echo 'F'; } } } } catch(Throwable $x){ echo 'C'; } echo 'a'; return 'E'; });
t(4,function(){ try { foreach(new DI([1],'o') as $b){ foreach(g([1,2]) as $c){ try { $a=[new D('p'),new D('q')]; usort($a, function($x,$y){ thr(); }); } finally { echo 'F'; } } } } catch(Throwable $x){ echo 'C'; } echo 'a'; return 'E'; });
t(5,function(){ try { foreach(new DI([1],'o') as $b){ foreach(g([1,2]) as $c){ try { echo 'x' . new S('t'); } finally { echo 'F'; } } } } catch(Throwable $x){ echo 'C'; } echo 'a'; return 'E'; });
t(6,function(){ try { foreach(new DI([1],'o') as $b){ foreach(g([1,2]) as $c){ try { (new G('t'))->nope; } finally { echo 'F'; } } } } catch(Throwable $x){ echo 'C'; } echo 'a'; return 'E'; });
t(7,function(){ try { foreach(new DI([1],'o') as $b){ foreach(g([1,2]) as $c){ try { id(new G('t'))->nope = new D('v'); } finally { echo 'F'; } } } } catch(Throwable $x){ echo 'C'; } echo 'a'; return 'E'; });
t(8,function(){ try { foreach(new DI([1],'o') as $b){ foreach(g([1,2]) as $c){ try { (new G('t'))->zz(new D('a')); } finally { echo 'F'; } } } } catch(Throwable $x){ echo 'C'; } echo 'a'; return 'E'; });
t(9,function(){ try { foreach(new DI([1],'o') as $b){ foreach(g([1,2]) as $c){ try { G::zs(new D('a')); } finally { echo 'F'; } } } } catch(Throwable $x){ echo 'C'; } echo 'a'; return 'E'; });
t(10,function(){ try { foreach(new DI([1],'o') as $b){ foreach(g([1,2]) as $c){ try { (new H('t'))->p; } finally { echo 'F'; } } } } catch(Throwable $x){ echo 'C'; } echo 'a'; return 'E'; });
t(11,function(){ try { foreach(new DI([1],'o') as $b){ foreach(g([1,2]) as $c){ try { id(new H('t'))->p = new D('v'); } finally { echo 'F'; } } } } catch(Throwable $x){ echo 'C'; } echo 'a'; return 'E'; });
t(12,function(){ try { foreach(new DI([1],'o') as $b){ foreach(g([1,2]) as $c){ try { tb(...[new D('s'), new D('s2')]); } finally { echo 'F'; } } } } catch(Throwable $x){ echo 'C'; } echo 'a'; return 'E'; });
t(13,function(){ try { foreach(new DI([1],'o') as $b){ foreach(g([1,2]) as $c){ try { tn(b: new D('b'), a: new D('a')); } finally { echo 'F'; } } } } catch(Throwable $x){ echo 'C'; } echo 'a'; return 'E'; });
t(14,function(){ try { foreach(new DI([1],'o') as $b){ foreach(g([1,2]) as $c){ try { td(new D('a')); } finally { echo 'F'; } } } } catch(Throwable $x){ echo 'C'; } echo 'a'; return 'E'; });
t(15,function(){ try { foreach(new DI([1],'o') as $b){ foreach(g([1,2]) as $c){ try { new K(new D('a')); } finally { echo 'F'; } } } } catch(Throwable $x){ echo 'C'; } echo 'a'; return 'E'; });
t(16,function(){ try { foreach(new DI([1],'o') as $b){ foreach(g([1,2]) as $c){ try { $r = clone new Cl('t'); } finally { echo 'F'; } } } } catch(Throwable $x){ echo 'C'; } echo 'a'; return 'E'; });
t(17,function(){ try { foreach(new DI([1],'o') as $b){ foreach(g([1,2]) as $c){ try { foreach(gd(new D('g')) as $v){ thr(); } } finally { echo 'F'; } } } } catch(Throwable $x){ echo 'C'; } echo 'a'; return 'E'; });
t(18,function(){ try { foreach(new DI([1],'o') as $b){ foreach(g([1,2]) as $c){ try { iterator_to_array(gt(new D('g'))); } finally { echo 'F'; } } } } catch(Throwable $x){ echo 'C'; } echo 'a'; return 'E'; });
t(19,function(){ try { foreach(new DI([1],'o') as $b){ foreach(g([1,2]) as $c){ try { throw new XE('e', 0, new XE('p')); } finally { echo 'F'; } } } } catch(Throwable $x){ echo 'C'; } echo 'a'; return 'E'; });
t(20,function(){ try { foreach(new DI([1],'o') as $b){ foreach(g([1,2]) as $c){ try { [$p, $q] = [new D('l'), thr()]; } finally { echo 'F'; } } } } catch(Throwable $x){ echo 'C'; } echo 'a'; return 'E'; });
t(21,function(){ try { foreach(new DI([1],'o') as $b){ foreach(g([1,2]) as $c){ try { sprintf('%s%s', new D('t'), new S('s')); } finally { echo 'F'; } } } } catch(Throwable $x){ echo 'C'; } echo 'a'; return 'E'; });
t(22,function(){ try { foreach(new DI([1],'o') as $b){ foreach(g([1,2]) as $c){ try { array_filter([new D('f1'), new D('f2')], function($o){ thr(); }); } finally { echo 'F'; } } } } catch(Throwable $x){ echo 'C'; } echo 'a'; return 'E'; });
t(23,function(){ try { foreach(new DI([1],'o') as $b){ foreach(g([1,2]) as $c){ try { ((new D('r'))->m(...))(thr()); } finally { echo 'F'; } } } } catch(Throwable $x){ echo 'C'; } echo 'a'; return 'E'; });
t(24,function(){ try { foreach(new DI([1],'o') as $b){ foreach(g([1,2]) as $c){ try { (new D('st'))::sthr(new D('a')); } finally { echo 'F'; } } } } catch(Throwable $x){ echo 'C'; } echo 'a'; return 'E'; });
t(25,function(){ try { foreach(new DI([1],'o') as $b){ foreach(g([1,2]) as $c){ try { id(new D('t'), match(true){ true => thr() }); } finally { echo 'F'; } } } } catch(Throwable $x){ echo 'C'; } echo 'a'; return 'E'; });
t(26,function(){ try { foreach(new DI([1],'o') as $b){ foreach(g([1,2]) as $c){ try { (new D('nl'))?->m(thr()); } finally { echo 'F'; } } } } catch(Throwable $x){ echo 'C'; } echo 'a'; return 'E'; });
t(27,function(){ try { foreach(new DI([1],'o') as $b){ foreach(g([1,2]) as $c){ try { $r = [new D('k1')][thr()]; } finally { echo 'F'; } } } } catch(Throwable $x){ echo 'C'; } echo 'a'; return 'E'; });
t(28,function(){ try { foreach(new DI([1],'o') as $b){ foreach(g([1,2]) as $c){ try { isset((new G('i'))->q); } finally { echo 'F'; } } } } catch(Throwable $x){ echo 'C'; } echo 'a'; return 'E'; });
t(29,function(){ try { foreach(new DI([1],'o') as $b){ foreach(g([1,2]) as $c){ try { json_encode([new D('je'), new J('j')]); } finally { echo 'F'; } } } } catch(Throwable $x){ echo 'C'; } echo 'a'; return 'E'; });
t(30,function(){ try { foreach(new DI([1],'o') as $b){ foreach(g([1,2]) as $c){ try { count(new Cn('c')); } finally { echo 'F'; } } } } catch(Throwable $x){ echo 'C'; } echo 'a'; return 'E'; });
t(31,function(){ try { foreach(new DI([1],'o') as $b){ foreach(g([1,2]) as $c){ try { (new AA('aa'))[new D('key')]; } finally { echo 'F'; } } } } catch(Throwable $x){ echo 'C'; } echo 'a'; return 'E'; });
t(32,function(){ try { foreach(new DI([1],'o') as $b){ foreach(g([1,2]) as $c){ try { $o = new AA('aa'); $o[new D('key')] = new D('val'); } finally { echo 'F'; } } } } catch(Throwable $x){ echo 'C'; } echo 'a'; return 'E'; });
t(33,function(){ try { foreach(new DI([1],'o') as $b){ foreach(g([1,2]) as $c){ try { iterator_to_array(new DT([1,2],'dt')); } finally { echo 'F'; } } } } catch(Throwable $x){ echo 'C'; } echo 'a'; return 'E'; });
t(34,function(){ try { foreach(new DI([1],'o') as $b){ foreach(g([1,2]) as $c){ try { foreach(new IA('ia') as $v){} } finally { echo 'F'; } } } } catch(Throwable $x){ echo 'C'; } echo 'a'; return 'E'; });
t(35,function(){ try { foreach(new DI([1],'o') as $b){ foreach(g([1,2]) as $c){ try { str_repeat(new S('s'), 2); } finally { echo 'F'; } } } } catch(Throwable $x){ echo 'C'; } echo 'a'; return 'E'; });
t(36,function(){ try { foreach(new DI([1],'o') as $b){ foreach(g([1,2]) as $c){ try { $r = (string)new S('s'); } finally { echo 'F'; } } } } catch(Throwable $x){ echo 'C'; } echo 'a'; return 'E'; });
t(37,function(){ try { foreach(new DI([1],'o') as $b){ foreach(g([1,2]) as $c){ try { serialize([new D('se'), new Sl('sl')]); } finally { echo 'F'; } } } } catch(Throwable $x){ echo 'C'; } echo 'a'; return 'E'; });
t(38,function(){ try { foreach(new DI([1],'o') as $b){ foreach(g([1,2]) as $c){ try { (new ReflectionMethod('T','boom'))->invoke(new T('rt'), new D('ra')); } finally { echo 'F'; } } } } catch(Throwable $x){ echo 'C'; } echo 'a'; return 'E'; });
t(39,function(){ try { foreach(new DI([1],'o') as $b){ foreach(g([1,2]) as $c){ try { (function(D ...$p){ thr(); })(new D('v1'), new D('v2')); } finally { echo 'F'; } } } } catch(Throwable $x){ echo 'C'; } echo 'a'; return 'E'; });
t(40,function(){ try { foreach(new DI([1],'o') as $b){ foreach(g([1,2]) as $c){ try { (fn(int $i)=>1)(new D('te')); } finally { echo 'F'; } } } } catch(Throwable $x){ echo 'C'; } echo 'a'; return 'E'; });
t(41,function(){ try { foreach(new DI([1],'o') as $b){ foreach(g([1,2]) as $c){ try { tn(a: new D('h'), zz: 1); } finally { echo 'F'; } } } } catch(Throwable $x){ echo 'C'; } echo 'a'; return 'E'; });
t(42,function(){ try { foreach(new DI([1],'o') as $b){ foreach(g([1,2]) as $c){ try { (new D('uc'))->undefinedMethod(new D('ua')); } finally { echo 'F'; } } } } catch(Throwable $x){ echo 'C'; } echo 'a'; return 'E'; });
t(43,function(){ try { foreach(new DI([1],'o') as $b){ foreach(g([1,2]) as $c){ try { nofunc(new D('nf')); } finally { echo 'F'; } } } } catch(Throwable $x){ echo 'C'; } echo 'a'; return 'E'; });
t(44,function(){ try { foreach(new DI([1],'o') as $b){ foreach(g([1,2]) as $c){ try { id(new D('dz'), 1 % 0); } finally { echo 'F'; } } } } catch(Throwable $x){ echo 'C'; } echo 'a'; return 'E'; });
t(45,function(){ try { foreach(new DI([1],'o') as $b){ foreach(g([1,2]) as $c){ try { (new Inv('iv'))(new D('ia')); } finally { echo 'F'; } } } } catch(Throwable $x){ echo 'C'; } echo 'a'; return 'E'; });
t(46,function(){ try { foreach(new DI([1],'o') as $b){ foreach(g([1,2]) as $c){ try { array_walk($w, fn($v)=>1, new D('aw'), thr()); } finally { echo 'F'; } } } } catch(Throwable $x){ echo 'C'; } echo 'a'; return 'E'; });
t(47,function(){ try { foreach(new DI([1],'o') as $b){ foreach(g([1,2]) as $c){ try { $r = new D('n1') <=> thr(); } finally { echo 'F'; } } } } catch(Throwable $x){ echo 'C'; } echo 'a'; return 'E'; });
t(48,function(){ try { foreach(new DI([1],'o') as $b){ foreach(g([1,2]) as $c){ try { $r = [...[new D('sp')], ...g([thr()])]; } finally { echo 'F'; } } } } catch(Throwable $x){ echo 'C'; } echo 'a'; return 'E'; });
t(49,function(){ try { foreach(new DI([1],'o') as $b){ foreach(g([1,2]) as $c){ try { $r = implode(',', [new D('im'), new S('is')]); } finally { echo 'F'; } } } } catch(Throwable $x){ echo 'C'; } echo 'a'; return 'E'; });
t(50,function(){ try { foreach(new DI([1],'o') as $b){ foreach(g([1,2]) as $c){ try { $c = Closure::fromCallable([new T('fc'),'boom']); $c(new D('fa')); } finally { echo 'F'; } } } } catch(Throwable $x){ echo 'C'; } echo 'a'; return 'E'; });
t(51,function(){ try { foreach(new DI([1],'o') as $b){ foreach(g([1,2]) as $c){ try { $r = 'a' . new D('in') . new S('si'); } finally { echo 'F'; } } } } catch(Throwable $x){ echo 'C'; } echo 'a'; return 'E'; });
t(52,function(){ try { foreach(new DI([1],'o') as $b){ foreach(g([1,2]) as $c){ try { (new D('ch'))->m(new D('c1'))->m(new D('c2'))->und(); } finally { echo 'F'; } } } } catch(Throwable $x){ echo 'C'; } echo 'a'; return 'E'; });
t(53,function(){ try { foreach(new DI([1],'o') as $b){ foreach(g([1,2]) as $c){ try { $r = array_map(null, [new D('z1')], [thr()]); } finally { echo 'F'; } } } } catch(Throwable $x){ echo 'C'; } echo 'a'; return 'E'; });
t(54,function(){ try { foreach(new DI([1],'o') as $b){ foreach(g([1,2]) as $c){ try { static $sv; $sv = [new D('sv'), thr()]; } finally { echo 'F'; } } } } catch(Throwable $x){ echo 'C'; } echo 'a'; return 'E'; });
t(55,function(){ try { foreach(new DI([1],'o') as $b){ foreach(g([1,2]) as $c){ try { print_r(new S('pr') . 'x'); } finally { echo 'F'; } } } } catch(Throwable $x){ echo 'C'; } echo 'a'; return 'E'; });
t(56,function(){ try { foreach(new DI([1],'o') as $b){ foreach(g([1,2]) as $c){ try { $r = new D('tn') ?: thr(); $r->m(thr()); } finally { echo 'F'; } } } } catch(Throwable $x){ echo 'C'; } echo 'a'; return 'E'; });
t(57,function(){ try { foreach(new DI([1],'o') as $b){ foreach(g([1,2]) as $c){ try { list('k'=>$p) = ['k'=>new D('lk'), 'z'=>thr()]; } finally { echo 'F'; } } } } catch(Throwable $x){ echo 'C'; } echo 'a'; return 'E'; });
t(58,function(){ try { foreach(new DI([1],'o') as $b){ foreach(g([1,2]) as $c){ try { echo id(new D('e1')), thr(); } finally { echo 'F'; } } } } catch(Throwable $x){ echo 'C'; } echo 'a'; return 'E'; });
t(59,function(){ try { foreach(new DI([1],'o') as $b){ foreach(g([1,2]) as $c){ try { $r = (new D('ar'))->m(...array_map(fn($x)=>thr(), [1])); } finally { echo 'F'; } } } } catch(Throwable $x){ echo 'C'; } echo 'a'; return 'E'; });
t(60,function(){ try { foreach(new DI([1],'o') as $b){ foreach(g([1,2]) as $c){ try { $r = usort($b2, 'thr') + (new D('pl'))->m(thr())->t; } finally { echo 'F'; } } } } catch(Throwable $x){ echo 'C'; } echo 'a'; return 'E'; });
echo "#61 end\n";
