<?php
class D { function __construct(public $t){} function __destruct(){ echo '~',$this->t; } function m(...$a){ return $this; }
 function run(...$a){ try { foreach([1,2] as $i){ throw new LogicException('l'); } } catch(LogicException $e){ echo 'C'; } return 'r'; } static function srun(...$a){ try { foreach([1,2] as $i){ throw new LogicException('l'); } } catch(LogicException $e){ echo 'C'; } return 's'; } function __toString(){ try { foreach([1,2] as $i){ throw new LogicException('l'); } } catch(LogicException $e){ echo 'C'; } return 'str'; } function __get($n){ try { foreach([1,2] as $i){ throw new LogicException('l'); } } catch(LogicException $e){ echo 'C'; } return 'g'; } function __set($n,$v){ try { foreach([1,2] as $i){ throw new LogicException('l'); } } catch(LogicException $e){ echo 'C'; } } function __call($n,$a){ try { foreach([1,2] as $i){ throw new LogicException('l'); } } catch(LogicException $e){ echo 'C'; } return 'c'; } static function __callStatic($n,$a){ try { foreach([1,2] as $i){ throw new LogicException('l'); } } catch(LogicException $e){ echo 'C'; } return 'cs'; } function __invoke(...$a){ try { foreach([1,2] as $i){ throw new LogicException('l'); } } catch(LogicException $e){ echo 'C'; } return 'i'; } function __isset($n){ try { foreach([1,2] as $i){ throw new LogicException('l'); } } catch(LogicException $e){ echo 'C'; } return true; } }
class H { function __construct(public $t){} function __destruct(){ echo '~',$this->t; } public $p { get { try { foreach([1,2] as $i){ throw new LogicException('l'); } } catch(LogicException $e){ echo 'C'; } return 'hg'; } set { try { foreach([1,2] as $i){ throw new LogicException('l'); } } catch(LogicException $e){ echo 'C'; } } } }
class DI implements Iterator { private $i=0; function __construct(private $a,private $t){}
 function current(): mixed { try { foreach([1,2] as $i){ throw new LogicException('l'); } } catch(LogicException $e){ echo 'C'; } return $this->a[$this->i]; } function key(): mixed { return $this->i; }
 function next(): void { $this->i++; } function rewind(): void { $this->i=0; } function valid(): bool { return $this->i<count($this->a); }
 function __destruct(){ echo '~',$this->t; } }
class AA implements ArrayAccess, Countable, JsonSerializable, IteratorAggregate { function __construct(public $t){} function __destruct(){ echo '~',$this->t; } function offsetGet($k): mixed { try { foreach([1,2] as $i){ throw new LogicException('l'); } } catch(LogicException $e){ echo 'C'; } return 1; } function offsetSet($k,$v): void { try { foreach([1,2] as $i){ throw new LogicException('l'); } } catch(LogicException $e){ echo 'C'; } } function offsetExists($k): bool { try { foreach([1,2] as $i){ throw new LogicException('l'); } } catch(LogicException $e){ echo 'C'; } return true; } function offsetUnset($k): void { try { foreach([1,2] as $i){ throw new LogicException('l'); } } catch(LogicException $e){ echo 'C'; } } function count(): int { try { foreach([1,2] as $i){ throw new LogicException('l'); } } catch(LogicException $e){ echo 'C'; } return 3; } function jsonSerialize(): mixed { try { foreach([1,2] as $i){ throw new LogicException('l'); } } catch(LogicException $e){ echo 'C'; } return 1; } function getIterator(): Iterator { try { foreach([1,2] as $i){ throw new LogicException('l'); } } catch(LogicException $e){ echo 'C'; } return new ArrayIterator([1]); } }
function land(...$a){ try { foreach([1,2] as $i){ throw new LogicException('l'); } } catch(LogicException $e){ echo 'C'; } return $a[0]??null; }
function gl(...$a){ try { foreach([1,2] as $i){ throw new LogicException('l'); } } catch(LogicException $e){ echo 'C'; } yield 1; try { foreach([1,2] as $i){ throw new LogicException('l'); } } catch(LogicException $e){ echo 'C'; } yield 2; }
function id(...$a){ return $a[0]??null; }
function t($n,$f){ echo "#$n "; try { $r=$f(); } catch(Throwable $x){ $r=get_class($x); } unset($x); $f=null; echo '|',is_object($r)?'obj':(is_array($r)?'arr':var_export($r,true)),"\n"; }
$w=[1];
echo "#1 "; foreach([1,2] as $b){ array_map('land', [new D('t')]); echo 'i'; } echo "a\n";
echo "#2 "; foreach([1,2] as $b){ array_map(fn($o)=>land(), [new D('t'), new D('u')]); echo 'i'; } echo "a\n";
echo "#3 "; foreach([1,2] as $b){ array_filter([new D('t')], 'land'); echo 'i'; } echo "a\n";
echo "#4 "; foreach([1,2] as $b){ array_reduce([new D('t')], 'land'); echo 'i'; } echo "a\n";
echo "#5 "; foreach([1,2] as $b){ call_user_func('land', new D('t')); echo 'i'; } echo "a\n";
echo "#6 "; foreach([1,2] as $b){ call_user_func_array('land', [new D('t')]); echo 'i'; } echo "a\n";
echo "#7 "; foreach([1,2] as $b){ $a=[new D('t'), new D('u')]; usort($a, fn($x,$y)=>land() ? 0 : 0); $a=null; echo 'i'; } echo "a\n";
echo "#8 "; foreach([1,2] as $b){ preg_replace_callback('/a/', 'land', id('a', new D('t'))); echo 'i'; } echo "a\n";
echo "#9 "; foreach([1,2] as $b){ array_walk($w, 'land', new D('t')); echo 'i'; } echo "a\n";
echo "#10 "; foreach([1,2] as $b){ iterator_to_array(gl(new D('t'))); echo 'i'; } echo "a\n";
echo "#11 "; foreach([1,2] as $b){ foreach(gl(new D('t')) as $v){ echo 'v'; } echo 'i'; } echo "a\n";
echo "#12 "; foreach([1,2] as $b){ (new D('t'))->run(new D('u')); echo 'i'; } echo "a\n";
echo "#13 "; foreach([1,2] as $b){ D::srun(new D('t')); echo 'i'; } echo "a\n";
echo "#14 "; foreach([1,2] as $b){ echo strlen(new D('t')); echo 'i'; } echo "a\n";
echo "#15 "; foreach([1,2] as $b){ echo (new D('t'))->nope; echo 'i'; } echo "a\n";
echo "#16 "; foreach([1,2] as $b){ id(new D('t'))->nope = new D('u'); echo 'i'; } echo "a\n";
echo "#17 "; foreach([1,2] as $b){ (new D('t'))->zz(new D('u')); echo 'i'; } echo "a\n";
echo "#18 "; foreach([1,2] as $b){ D::zs(new D('t')); echo 'i'; } echo "a\n";
echo "#19 "; foreach([1,2] as $b){ (new D('t'))(new D('u')); echo 'i'; } echo "a\n";
echo "#20 "; foreach([1,2] as $b){ echo isset(id(new D('t'))->q); echo 'i'; } echo "a\n";
echo "#21 "; foreach([1,2] as $b){ echo (new H('t'))->p; echo 'i'; } echo "a\n";
echo "#22 "; foreach([1,2] as $b){ id(new H('t'))->p = new D('u'); echo 'i'; } echo "a\n";
echo "#23 "; foreach([1,2] as $b){ foreach(new DI([1,2],'t') as $v){ echo 'v'; } echo 'i'; } echo "a\n";
echo "#24 "; foreach([1,2] as $b){ echo (new AA('t'))[new D('k')]; echo 'i'; } echo "a\n";
echo "#25 "; foreach([1,2] as $b){ id(new AA('t'))[new D('k')] = new D('v'); echo 'i'; } echo "a\n";
echo "#26 "; foreach([1,2] as $b){ echo count(new AA('t')); echo 'i'; } echo "a\n";
echo "#27 "; foreach([1,2] as $b){ echo json_encode([new AA('t')]); echo 'i'; } echo "a\n";
echo "#28 "; foreach([1,2] as $b){ foreach(new AA('t') as $v){ echo 'v'; } echo 'i'; } echo "a\n";
echo "#29 "; foreach([1,2] as $b){ echo implode(',', [new D('t'), new D('u')]); echo 'i'; } echo "a\n";
echo "#30 "; foreach([1,2] as $b){ echo sprintf('%s-%s', new D('t'), land(new D('u'))->t); echo 'i'; } echo "a\n";
echo "#31 "; foreach([1,2] as $b){ $c=land(...); $c(new D('t')); echo 'i'; } echo "a\n";
echo "#32 "; foreach([1,2] as $b){ $c=(new D('t'))->run(...); $c(new D('u')); $c=null; echo 'i'; } echo "a\n";
echo "#33 "; foreach([1,2] as $b){ (new ReflectionFunction('land'))->invoke(new D('t')); echo 'i'; } echo "a\n";
echo "#34 "; foreach([1,2] as $b){ land(...[new D('t'), new D('u')]); echo 'i'; } echo "a\n";
echo "#35 "; foreach([1,2] as $b){ land(a: new D('t'), b: new D('u')); echo 'i'; } echo "a\n";
echo "#36 "; foreach([1,2] as $b){ echo new D('t') . land(new D('u'))->t . new D('w'); echo 'i'; } echo "a\n";
echo "#37 "; foreach([1,2] as $b){ $r=[new D('t'), land(), new D('u')]; $r=null; echo 'i'; } echo "a\n";
echo "#38 "; foreach([1,2] as $b){ $r=match(land(new D('t'))->t){ 't' => new D('m'), default => 0 }; $r=null; echo 'i'; } echo "a\n";
echo "#39 "; foreach([1,2] as $b){ echo iterator_count(new AA('t')); echo 'i'; } echo "a\n";
echo "#40 "; foreach([1,2] as $b){ echo array_sum(array_map(fn($o)=>(int)land(1), [new D('t')])); echo 'i'; } echo "a\n";
echo "#41 end\n";
