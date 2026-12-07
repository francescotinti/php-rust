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
echo "#1 "; try { foreach([1,2] as $b){ array_map(function($o){ thr(); }, [new D('t')]); } } catch(Throwable $x){ echo 'C'; } unset($x); echo "a\n";
echo "#2 "; try { foreach([1,2] as $b){ call_user_func('thr', new D('t')); } } catch(Throwable $x){ echo 'C'; } unset($x); echo "a\n";
echo "#3 "; try { foreach([1,2] as $b){ call_user_func_array([new T('t'),'boom'], [new D('a')]); } } catch(Throwable $x){ echo 'C'; } unset($x); echo "a\n";
echo "#4 "; try { foreach([1,2] as $b){ $a=[new D('p'),new D('q')]; usort($a, function($x,$y){ thr(); }); } } catch(Throwable $x){ echo 'C'; } unset($x); echo "a\n";
echo "#5 "; try { foreach([1,2] as $b){ echo 'x' . new S('t'); } } catch(Throwable $x){ echo 'C'; } unset($x); echo "a\n";
echo "#6 "; try { foreach([1,2] as $b){ (new G('t'))->nope; } } catch(Throwable $x){ echo 'C'; } unset($x); echo "a\n";
echo "#7 "; try { foreach([1,2] as $b){ id(new G('t'))->nope = new D('v'); } } catch(Throwable $x){ echo 'C'; } unset($x); echo "a\n";
echo "#8 "; try { foreach([1,2] as $b){ (new G('t'))->zz(new D('a')); } } catch(Throwable $x){ echo 'C'; } unset($x); echo "a\n";
echo "#9 "; try { foreach([1,2] as $b){ G::zs(new D('a')); } } catch(Throwable $x){ echo 'C'; } unset($x); echo "a\n";
echo "#10 "; try { foreach([1,2] as $b){ (new H('t'))->p; } } catch(Throwable $x){ echo 'C'; } unset($x); echo "a\n";
echo "#11 "; try { foreach([1,2] as $b){ id(new H('t'))->p = new D('v'); } } catch(Throwable $x){ echo 'C'; } unset($x); echo "a\n";
echo "#12 "; try { foreach([1,2] as $b){ tb(...[new D('s'), new D('s2')]); } } catch(Throwable $x){ echo 'C'; } unset($x); echo "a\n";
echo "#13 "; try { foreach([1,2] as $b){ tn(b: new D('b'), a: new D('a')); } } catch(Throwable $x){ echo 'C'; } unset($x); echo "a\n";
echo "#14 "; try { foreach([1,2] as $b){ td(new D('a')); } } catch(Throwable $x){ echo 'C'; } unset($x); echo "a\n";
echo "#15 "; try { foreach([1,2] as $b){ new K(new D('a')); } } catch(Throwable $x){ echo 'C'; } unset($x); echo "a\n";
echo "#16 "; try { foreach([1,2] as $b){ $r = clone new Cl('t'); } } catch(Throwable $x){ echo 'C'; } unset($x); echo "a\n";
echo "#17 "; try { foreach([1,2] as $b){ foreach(gd(new D('g')) as $v){ thr(); } } } catch(Throwable $x){ echo 'C'; } unset($x); echo "a\n";
echo "#18 "; try { foreach([1,2] as $b){ iterator_to_array(gt(new D('g'))); } } catch(Throwable $x){ echo 'C'; } unset($x); echo "a\n";
echo "#19 "; try { foreach([1,2] as $b){ throw new XE('e', 0, new XE('p')); } } catch(Throwable $x){ echo 'C'; } unset($x); echo "a\n";
echo "#20 "; try { foreach([1,2] as $b){ [$p, $q] = [new D('l'), thr()]; } } catch(Throwable $x){ echo 'C'; } unset($x); echo "a\n";
echo "#21 "; try { foreach([1,2] as $b){ sprintf('%s%s', new D('t'), new S('s')); } } catch(Throwable $x){ echo 'C'; } unset($x); echo "a\n";
echo "#22 "; try { foreach([1,2] as $b){ array_filter([new D('f1'), new D('f2')], function($o){ thr(); }); } } catch(Throwable $x){ echo 'C'; } unset($x); echo "a\n";
echo "#23 "; try { foreach([1,2] as $b){ ((new D('r'))->m(...))(thr()); } } catch(Throwable $x){ echo 'C'; } unset($x); echo "a\n";
echo "#24 "; try { foreach([1,2] as $b){ (new D('st'))::sthr(new D('a')); } } catch(Throwable $x){ echo 'C'; } unset($x); echo "a\n";
echo "#25 "; try { foreach([1,2] as $b){ id(new D('t'), match(true){ true => thr() }); } } catch(Throwable $x){ echo 'C'; } unset($x); echo "a\n";
echo "#26 "; try { foreach([1,2] as $b){ (new D('nl'))?->m(thr()); } } catch(Throwable $x){ echo 'C'; } unset($x); echo "a\n";
echo "#27 "; try { foreach([1,2] as $b){ $r = [new D('k1')][thr()]; } } catch(Throwable $x){ echo 'C'; } unset($x); echo "a\n";
echo "#28 "; try { foreach([1,2] as $b){ isset((new G('i'))->q); } } catch(Throwable $x){ echo 'C'; } unset($x); echo "a\n";
echo "#29 "; try { foreach([1,2] as $b){ json_encode([new D('je'), new J('j')]); } } catch(Throwable $x){ echo 'C'; } unset($x); echo "a\n";
echo "#30 "; try { foreach([1,2] as $b){ count(new Cn('c')); } } catch(Throwable $x){ echo 'C'; } unset($x); echo "a\n";
echo "#31 "; try { foreach([1,2] as $b){ (new AA('aa'))[new D('key')]; } } catch(Throwable $x){ echo 'C'; } unset($x); echo "a\n";
echo "#32 "; try { foreach([1,2] as $b){ $o = new AA('aa'); $o[new D('key')] = new D('val'); } } catch(Throwable $x){ echo 'C'; } unset($x); echo "a\n";
echo "#33 "; try { foreach([1,2] as $b){ iterator_to_array(new DT([1,2],'dt')); } } catch(Throwable $x){ echo 'C'; } unset($x); echo "a\n";
echo "#34 "; try { foreach([1,2] as $b){ foreach(new IA('ia') as $v){} } } catch(Throwable $x){ echo 'C'; } unset($x); echo "a\n";
echo "#35 "; try { foreach([1,2] as $b){ str_repeat(new S('s'), 2); } } catch(Throwable $x){ echo 'C'; } unset($x); echo "a\n";
echo "#36 "; try { foreach([1,2] as $b){ $r = (string)new S('s'); } } catch(Throwable $x){ echo 'C'; } unset($x); echo "a\n";
echo "#37 "; try { foreach([1,2] as $b){ serialize([new D('se'), new Sl('sl')]); } } catch(Throwable $x){ echo 'C'; } unset($x); echo "a\n";
echo "#38 "; try { foreach([1,2] as $b){ (new ReflectionMethod('T','boom'))->invoke(new T('rt'), new D('ra')); } } catch(Throwable $x){ echo 'C'; } unset($x); echo "a\n";
echo "#39 "; try { foreach([1,2] as $b){ (function(D ...$p){ thr(); })(new D('v1'), new D('v2')); } } catch(Throwable $x){ echo 'C'; } unset($x); echo "a\n";
echo "#40 "; try { foreach([1,2] as $b){ (fn(int $i)=>1)(new D('te')); } } catch(Throwable $x){ echo 'C'; } unset($x); echo "a\n";
echo "#41 "; try { foreach([1,2] as $b){ tn(a: new D('h'), zz: 1); } } catch(Throwable $x){ echo 'C'; } unset($x); echo "a\n";
echo "#42 "; try { foreach([1,2] as $b){ (new D('uc'))->undefinedMethod(new D('ua')); } } catch(Throwable $x){ echo 'C'; } unset($x); echo "a\n";
echo "#43 "; try { foreach([1,2] as $b){ nofunc(new D('nf')); } } catch(Throwable $x){ echo 'C'; } unset($x); echo "a\n";
echo "#44 "; try { foreach([1,2] as $b){ id(new D('dz'), 1 % 0); } } catch(Throwable $x){ echo 'C'; } unset($x); echo "a\n";
echo "#45 "; try { foreach([1,2] as $b){ (new Inv('iv'))(new D('ia')); } } catch(Throwable $x){ echo 'C'; } unset($x); echo "a\n";
echo "#46 "; try { foreach([1,2] as $b){ array_walk($w, fn($v)=>1, new D('aw'), thr()); } } catch(Throwable $x){ echo 'C'; } unset($x); echo "a\n";
echo "#47 "; try { foreach([1,2] as $b){ $r = new D('n1') <=> thr(); } } catch(Throwable $x){ echo 'C'; } unset($x); echo "a\n";
echo "#48 "; try { foreach([1,2] as $b){ $r = [...[new D('sp')], ...g([thr()])]; } } catch(Throwable $x){ echo 'C'; } unset($x); echo "a\n";
echo "#49 "; try { foreach([1,2] as $b){ $r = implode(',', [new D('im'), new S('is')]); } } catch(Throwable $x){ echo 'C'; } unset($x); echo "a\n";
echo "#50 "; try { foreach([1,2] as $b){ $c = Closure::fromCallable([new T('fc'),'boom']); $c(new D('fa')); } } catch(Throwable $x){ echo 'C'; } unset($x); echo "a\n";
echo "#51 "; try { foreach([1,2] as $b){ $r = 'a' . new D('in') . new S('si'); } } catch(Throwable $x){ echo 'C'; } unset($x); echo "a\n";
echo "#52 "; try { foreach([1,2] as $b){ (new D('ch'))->m(new D('c1'))->m(new D('c2'))->und(); } } catch(Throwable $x){ echo 'C'; } unset($x); echo "a\n";
echo "#53 "; try { foreach([1,2] as $b){ $r = array_map(null, [new D('z1')], [thr()]); } } catch(Throwable $x){ echo 'C'; } unset($x); echo "a\n";
echo "#55 "; try { foreach([1,2] as $b){ print_r(new S('pr') . 'x'); } } catch(Throwable $x){ echo 'C'; } unset($x); echo "a\n";
echo "#56 "; try { foreach([1,2] as $b){ $r = new D('tn') ?: thr(); $r->m(thr()); } } catch(Throwable $x){ echo 'C'; } unset($x); echo "a\n";
echo "#57 "; try { foreach([1,2] as $b){ list('k'=>$p) = ['k'=>new D('lk'), 'z'=>thr()]; } } catch(Throwable $x){ echo 'C'; } unset($x); echo "a\n";
echo "#58 "; try { foreach([1,2] as $b){ echo id(new D('e1')), thr(); } } catch(Throwable $x){ echo 'C'; } unset($x); echo "a\n";
echo "#59 "; try { foreach([1,2] as $b){ $r = (new D('ar'))->m(...array_map(fn($x)=>thr(), [1])); } } catch(Throwable $x){ echo 'C'; } unset($x); echo "a\n";
echo "#60 "; try { foreach([1,2] as $b){ $r = usort($b2, 'thr') + (new D('pl'))->m(thr())->t; } } catch(Throwable $x){ echo 'C'; } unset($x); echo "a\n";
echo "#61 end\n";
