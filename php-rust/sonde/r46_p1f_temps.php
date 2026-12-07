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
t(1,function(){ $g=(function(){ try { foreach([1,2] as $b){ array_map(function($o){ thr(); }, [new D('t')]); yield 1; } } catch(Throwable $x){ echo 'C'; } echo 'a'; yield 2; })(); foreach($g as $v){ echo 'v'; } return 'E'; });
t(2,function(){ $g=(function(){ try { foreach([1,2] as $b){ call_user_func('thr', new D('t')); yield 1; } } catch(Throwable $x){ echo 'C'; } echo 'a'; yield 2; })(); foreach($g as $v){ echo 'v'; } return 'E'; });
t(3,function(){ $g=(function(){ try { foreach([1,2] as $b){ call_user_func_array([new T('t'),'boom'], [new D('a')]); yield 1; } } catch(Throwable $x){ echo 'C'; } echo 'a'; yield 2; })(); foreach($g as $v){ echo 'v'; } return 'E'; });
t(4,function(){ $g=(function(){ try { foreach([1,2] as $b){ $a=[new D('p'),new D('q')]; usort($a, function($x,$y){ thr(); }); yield 1; } } catch(Throwable $x){ echo 'C'; } echo 'a'; yield 2; })(); foreach($g as $v){ echo 'v'; } return 'E'; });
t(5,function(){ $g=(function(){ try { foreach([1,2] as $b){ echo 'x' . new S('t'); yield 1; } } catch(Throwable $x){ echo 'C'; } echo 'a'; yield 2; })(); foreach($g as $v){ echo 'v'; } return 'E'; });
t(6,function(){ $g=(function(){ try { foreach([1,2] as $b){ (new G('t'))->nope; yield 1; } } catch(Throwable $x){ echo 'C'; } echo 'a'; yield 2; })(); foreach($g as $v){ echo 'v'; } return 'E'; });
t(7,function(){ $g=(function(){ try { foreach([1,2] as $b){ id(new G('t'))->nope = new D('v'); yield 1; } } catch(Throwable $x){ echo 'C'; } echo 'a'; yield 2; })(); foreach($g as $v){ echo 'v'; } return 'E'; });
t(8,function(){ $g=(function(){ try { foreach([1,2] as $b){ (new G('t'))->zz(new D('a')); yield 1; } } catch(Throwable $x){ echo 'C'; } echo 'a'; yield 2; })(); foreach($g as $v){ echo 'v'; } return 'E'; });
t(9,function(){ $g=(function(){ try { foreach([1,2] as $b){ G::zs(new D('a')); yield 1; } } catch(Throwable $x){ echo 'C'; } echo 'a'; yield 2; })(); foreach($g as $v){ echo 'v'; } return 'E'; });
t(10,function(){ $g=(function(){ try { foreach([1,2] as $b){ (new H('t'))->p; yield 1; } } catch(Throwable $x){ echo 'C'; } echo 'a'; yield 2; })(); foreach($g as $v){ echo 'v'; } return 'E'; });
t(11,function(){ $g=(function(){ try { foreach([1,2] as $b){ id(new H('t'))->p = new D('v'); yield 1; } } catch(Throwable $x){ echo 'C'; } echo 'a'; yield 2; })(); foreach($g as $v){ echo 'v'; } return 'E'; });
t(12,function(){ $g=(function(){ try { foreach([1,2] as $b){ tb(...[new D('s'), new D('s2')]); yield 1; } } catch(Throwable $x){ echo 'C'; } echo 'a'; yield 2; })(); foreach($g as $v){ echo 'v'; } return 'E'; });
t(13,function(){ $g=(function(){ try { foreach([1,2] as $b){ tn(b: new D('b'), a: new D('a')); yield 1; } } catch(Throwable $x){ echo 'C'; } echo 'a'; yield 2; })(); foreach($g as $v){ echo 'v'; } return 'E'; });
t(14,function(){ $g=(function(){ try { foreach([1,2] as $b){ td(new D('a')); yield 1; } } catch(Throwable $x){ echo 'C'; } echo 'a'; yield 2; })(); foreach($g as $v){ echo 'v'; } return 'E'; });
t(15,function(){ $g=(function(){ try { foreach([1,2] as $b){ new K(new D('a')); yield 1; } } catch(Throwable $x){ echo 'C'; } echo 'a'; yield 2; })(); foreach($g as $v){ echo 'v'; } return 'E'; });
t(16,function(){ $g=(function(){ try { foreach([1,2] as $b){ $r = clone new Cl('t'); yield 1; } } catch(Throwable $x){ echo 'C'; } echo 'a'; yield 2; })(); foreach($g as $v){ echo 'v'; } return 'E'; });
t(17,function(){ $g=(function(){ try { foreach([1,2] as $b){ foreach(gd(new D('g')) as $v){ thr(); } yield 1; } } catch(Throwable $x){ echo 'C'; } echo 'a'; yield 2; })(); foreach($g as $v){ echo 'v'; } return 'E'; });
t(18,function(){ $g=(function(){ try { foreach([1,2] as $b){ iterator_to_array(gt(new D('g'))); yield 1; } } catch(Throwable $x){ echo 'C'; } echo 'a'; yield 2; })(); foreach($g as $v){ echo 'v'; } return 'E'; });
t(19,function(){ $g=(function(){ try { foreach([1,2] as $b){ throw new XE('e', 0, new XE('p')); yield 1; } } catch(Throwable $x){ echo 'C'; } echo 'a'; yield 2; })(); foreach($g as $v){ echo 'v'; } return 'E'; });
t(20,function(){ $g=(function(){ try { foreach([1,2] as $b){ [$p, $q] = [new D('l'), thr()]; yield 1; } } catch(Throwable $x){ echo 'C'; } echo 'a'; yield 2; })(); foreach($g as $v){ echo 'v'; } return 'E'; });
t(21,function(){ $g=(function(){ try { foreach([1,2] as $b){ sprintf('%s%s', new D('t'), new S('s')); yield 1; } } catch(Throwable $x){ echo 'C'; } echo 'a'; yield 2; })(); foreach($g as $v){ echo 'v'; } return 'E'; });
t(22,function(){ $g=(function(){ try { foreach([1,2] as $b){ array_filter([new D('f1'), new D('f2')], function($o){ thr(); }); yield 1; } } catch(Throwable $x){ echo 'C'; } echo 'a'; yield 2; })(); foreach($g as $v){ echo 'v'; } return 'E'; });
t(23,function(){ $g=(function(){ try { foreach([1,2] as $b){ ((new D('r'))->m(...))(thr()); yield 1; } } catch(Throwable $x){ echo 'C'; } echo 'a'; yield 2; })(); foreach($g as $v){ echo 'v'; } return 'E'; });
t(24,function(){ $g=(function(){ try { foreach([1,2] as $b){ (new D('st'))::sthr(new D('a')); yield 1; } } catch(Throwable $x){ echo 'C'; } echo 'a'; yield 2; })(); foreach($g as $v){ echo 'v'; } return 'E'; });
t(25,function(){ $g=(function(){ try { foreach([1,2] as $b){ id(new D('t'), match(true){ true => thr() }); yield 1; } } catch(Throwable $x){ echo 'C'; } echo 'a'; yield 2; })(); foreach($g as $v){ echo 'v'; } return 'E'; });
t(26,function(){ $g=(function(){ try { foreach([1,2] as $b){ (new D('nl'))?->m(thr()); yield 1; } } catch(Throwable $x){ echo 'C'; } echo 'a'; yield 2; })(); foreach($g as $v){ echo 'v'; } return 'E'; });
t(27,function(){ $g=(function(){ try { foreach([1,2] as $b){ $r = [new D('k1')][thr()]; yield 1; } } catch(Throwable $x){ echo 'C'; } echo 'a'; yield 2; })(); foreach($g as $v){ echo 'v'; } return 'E'; });
t(28,function(){ $g=(function(){ try { foreach([1,2] as $b){ isset((new G('i'))->q); yield 1; } } catch(Throwable $x){ echo 'C'; } echo 'a'; yield 2; })(); foreach($g as $v){ echo 'v'; } return 'E'; });
t(29,function(){ $g=(function(){ try { foreach([1,2] as $b){ json_encode([new D('je'), new J('j')]); yield 1; } } catch(Throwable $x){ echo 'C'; } echo 'a'; yield 2; })(); foreach($g as $v){ echo 'v'; } return 'E'; });
t(30,function(){ $g=(function(){ try { foreach([1,2] as $b){ count(new Cn('c')); yield 1; } } catch(Throwable $x){ echo 'C'; } echo 'a'; yield 2; })(); foreach($g as $v){ echo 'v'; } return 'E'; });
t(31,function(){ $g=(function(){ try { foreach([1,2] as $b){ (new AA('aa'))[new D('key')]; yield 1; } } catch(Throwable $x){ echo 'C'; } echo 'a'; yield 2; })(); foreach($g as $v){ echo 'v'; } return 'E'; });
t(32,function(){ $g=(function(){ try { foreach([1,2] as $b){ $o = new AA('aa'); $o[new D('key')] = new D('val'); yield 1; } } catch(Throwable $x){ echo 'C'; } echo 'a'; yield 2; })(); foreach($g as $v){ echo 'v'; } return 'E'; });
t(33,function(){ $g=(function(){ try { foreach([1,2] as $b){ iterator_to_array(new DT([1,2],'dt')); yield 1; } } catch(Throwable $x){ echo 'C'; } echo 'a'; yield 2; })(); foreach($g as $v){ echo 'v'; } return 'E'; });
t(34,function(){ $g=(function(){ try { foreach([1,2] as $b){ foreach(new IA('ia') as $v){} yield 1; } } catch(Throwable $x){ echo 'C'; } echo 'a'; yield 2; })(); foreach($g as $v){ echo 'v'; } return 'E'; });
t(35,function(){ $g=(function(){ try { foreach([1,2] as $b){ str_repeat(new S('s'), 2); yield 1; } } catch(Throwable $x){ echo 'C'; } echo 'a'; yield 2; })(); foreach($g as $v){ echo 'v'; } return 'E'; });
t(36,function(){ $g=(function(){ try { foreach([1,2] as $b){ $r = (string)new S('s'); yield 1; } } catch(Throwable $x){ echo 'C'; } echo 'a'; yield 2; })(); foreach($g as $v){ echo 'v'; } return 'E'; });
t(37,function(){ $g=(function(){ try { foreach([1,2] as $b){ serialize([new D('se'), new Sl('sl')]); yield 1; } } catch(Throwable $x){ echo 'C'; } echo 'a'; yield 2; })(); foreach($g as $v){ echo 'v'; } return 'E'; });
t(38,function(){ $g=(function(){ try { foreach([1,2] as $b){ (new ReflectionMethod('T','boom'))->invoke(new T('rt'), new D('ra')); yield 1; } } catch(Throwable $x){ echo 'C'; } echo 'a'; yield 2; })(); foreach($g as $v){ echo 'v'; } return 'E'; });
t(39,function(){ $g=(function(){ try { foreach([1,2] as $b){ (function(D ...$p){ thr(); })(new D('v1'), new D('v2')); yield 1; } } catch(Throwable $x){ echo 'C'; } echo 'a'; yield 2; })(); foreach($g as $v){ echo 'v'; } return 'E'; });
t(40,function(){ $g=(function(){ try { foreach([1,2] as $b){ (fn(int $i)=>1)(new D('te')); yield 1; } } catch(Throwable $x){ echo 'C'; } echo 'a'; yield 2; })(); foreach($g as $v){ echo 'v'; } return 'E'; });
t(41,function(){ $g=(function(){ try { foreach([1,2] as $b){ tn(a: new D('h'), zz: 1); yield 1; } } catch(Throwable $x){ echo 'C'; } echo 'a'; yield 2; })(); foreach($g as $v){ echo 'v'; } return 'E'; });
t(42,function(){ $g=(function(){ try { foreach([1,2] as $b){ (new D('uc'))->undefinedMethod(new D('ua')); yield 1; } } catch(Throwable $x){ echo 'C'; } echo 'a'; yield 2; })(); foreach($g as $v){ echo 'v'; } return 'E'; });
t(43,function(){ $g=(function(){ try { foreach([1,2] as $b){ nofunc(new D('nf')); yield 1; } } catch(Throwable $x){ echo 'C'; } echo 'a'; yield 2; })(); foreach($g as $v){ echo 'v'; } return 'E'; });
t(44,function(){ $g=(function(){ try { foreach([1,2] as $b){ id(new D('dz'), 1 % 0); yield 1; } } catch(Throwable $x){ echo 'C'; } echo 'a'; yield 2; })(); foreach($g as $v){ echo 'v'; } return 'E'; });
t(45,function(){ $g=(function(){ try { foreach([1,2] as $b){ (new Inv('iv'))(new D('ia')); yield 1; } } catch(Throwable $x){ echo 'C'; } echo 'a'; yield 2; })(); foreach($g as $v){ echo 'v'; } return 'E'; });
t(46,function(){ $g=(function(){ try { foreach([1,2] as $b){ array_walk($w, fn($v)=>1, new D('aw'), thr()); yield 1; } } catch(Throwable $x){ echo 'C'; } echo 'a'; yield 2; })(); foreach($g as $v){ echo 'v'; } return 'E'; });
t(47,function(){ $g=(function(){ try { foreach([1,2] as $b){ $r = new D('n1') <=> thr(); yield 1; } } catch(Throwable $x){ echo 'C'; } echo 'a'; yield 2; })(); foreach($g as $v){ echo 'v'; } return 'E'; });
t(48,function(){ $g=(function(){ try { foreach([1,2] as $b){ $r = [...[new D('sp')], ...g([thr()])]; yield 1; } } catch(Throwable $x){ echo 'C'; } echo 'a'; yield 2; })(); foreach($g as $v){ echo 'v'; } return 'E'; });
t(49,function(){ $g=(function(){ try { foreach([1,2] as $b){ $r = implode(',', [new D('im'), new S('is')]); yield 1; } } catch(Throwable $x){ echo 'C'; } echo 'a'; yield 2; })(); foreach($g as $v){ echo 'v'; } return 'E'; });
t(50,function(){ $g=(function(){ try { foreach([1,2] as $b){ $c = Closure::fromCallable([new T('fc'),'boom']); $c(new D('fa')); yield 1; } } catch(Throwable $x){ echo 'C'; } echo 'a'; yield 2; })(); foreach($g as $v){ echo 'v'; } return 'E'; });
t(51,function(){ $g=(function(){ try { foreach([1,2] as $b){ $r = 'a' . new D('in') . new S('si'); yield 1; } } catch(Throwable $x){ echo 'C'; } echo 'a'; yield 2; })(); foreach($g as $v){ echo 'v'; } return 'E'; });
t(52,function(){ $g=(function(){ try { foreach([1,2] as $b){ (new D('ch'))->m(new D('c1'))->m(new D('c2'))->und(); yield 1; } } catch(Throwable $x){ echo 'C'; } echo 'a'; yield 2; })(); foreach($g as $v){ echo 'v'; } return 'E'; });
t(53,function(){ $g=(function(){ try { foreach([1,2] as $b){ $r = array_map(null, [new D('z1')], [thr()]); yield 1; } } catch(Throwable $x){ echo 'C'; } echo 'a'; yield 2; })(); foreach($g as $v){ echo 'v'; } return 'E'; });
t(54,function(){ $g=(function(){ try { foreach([1,2] as $b){ static $sv; $sv = [new D('sv'), thr()]; yield 1; } } catch(Throwable $x){ echo 'C'; } echo 'a'; yield 2; })(); foreach($g as $v){ echo 'v'; } return 'E'; });
t(55,function(){ $g=(function(){ try { foreach([1,2] as $b){ print_r(new S('pr') . 'x'); yield 1; } } catch(Throwable $x){ echo 'C'; } echo 'a'; yield 2; })(); foreach($g as $v){ echo 'v'; } return 'E'; });
t(56,function(){ $g=(function(){ try { foreach([1,2] as $b){ $r = new D('tn') ?: thr(); $r->m(thr()); yield 1; } } catch(Throwable $x){ echo 'C'; } echo 'a'; yield 2; })(); foreach($g as $v){ echo 'v'; } return 'E'; });
t(57,function(){ $g=(function(){ try { foreach([1,2] as $b){ list('k'=>$p) = ['k'=>new D('lk'), 'z'=>thr()]; yield 1; } } catch(Throwable $x){ echo 'C'; } echo 'a'; yield 2; })(); foreach($g as $v){ echo 'v'; } return 'E'; });
t(58,function(){ $g=(function(){ try { foreach([1,2] as $b){ echo id(new D('e1')), thr(); yield 1; } } catch(Throwable $x){ echo 'C'; } echo 'a'; yield 2; })(); foreach($g as $v){ echo 'v'; } return 'E'; });
t(59,function(){ $g=(function(){ try { foreach([1,2] as $b){ $r = (new D('ar'))->m(...array_map(fn($x)=>thr(), [1])); yield 1; } } catch(Throwable $x){ echo 'C'; } echo 'a'; yield 2; })(); foreach($g as $v){ echo 'v'; } return 'E'; });
t(60,function(){ $g=(function(){ try { foreach([1,2] as $b){ $r = usort($b2, 'thr') + (new D('pl'))->m(thr())->t; yield 1; } } catch(Throwable $x){ echo 'C'; } echo 'a'; yield 2; })(); foreach($g as $v){ echo 'v'; } return 'E'; });
echo "#61 end\n";
