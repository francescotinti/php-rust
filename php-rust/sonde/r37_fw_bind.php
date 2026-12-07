<?php
$GLOBALS['n']=0;
function t($f){ $n=++$GLOBALS['n']; echo "#$n "; try{ echo json_encode($f()),"\n"; }catch(\Throwable $e){ echo get_class($e),': ',$e->getMessage(),"\n"; } }
class Ent { private $id = 7; protected $name = 'n'; private static $reg = ['x']; const C = 'c'; private function secret($a){ return "s$a"; } }
class Sub extends Ent { private $id = 8; public $extra = 'e'; }
class MyAO extends ArrayObject { private $p = 'p'; }
class MyEx extends Exception { private $z = 'z'; }
class Macro { static $macros = []; static function macro($n, $f){ static::$macros[$n] = $f; } function __call($n, $a){ $f = static::$macros[$n]; if ($f instanceof Closure) $f = $f->bindTo($this, static::class); return $f(...$a); } static function __callStatic($n, $a){ $f = static::$macros[$n]; if ($f instanceof Closure) $f = $f->bindTo(null, static::class); return $f(...$a); } public $v = 5; }
class Pipe { function then($stack, $pipe){ return function ($p) use ($stack, $pipe) { return $pipe($p, $stack); }; } function run($pipes, $x){ return array_reduce(array_reverse($pipes), [$this, 'then'], fn($p) => $p)($x); } }
class Hook { public $cbs = []; function add($cb){ $this->cbs[] = $cb; } function fire(...$a){ $o = []; foreach ($this->cbs as $cb) $o[] = call_user_func_array($cb, $a); return $o; } function a($x){ return "a$x"; } static function b($x){ return "b$x"; } function reg(){ $this->add([$this, 'a']); $this->add([self::class, 'b']); $this->add(Closure::fromCallable([$this, 'a'])); $this->add($this->a(...)); $this->add(self::b(...)); $this->add('Hook::b'); return $this; } }
t(fn() => Closure::bind(fn() => $this->id, new Ent, Ent::class)());
t(fn() => Closure::bind(fn() => $this->id, new Sub, Ent::class)());
t(fn() => Closure::bind(fn() => $this->id, new Sub, Sub::class)());
t(fn() => (fn() => $this->name)->call(new Sub));
t(fn() => (fn() => $this->secret(1))->call(new Ent));
t(fn() => Closure::bind(fn() => static::$reg, null, Ent::class)());
t(fn() => Closure::bind(fn() => self::C . static::class, null, Sub::class)());
t(fn() => Closure::bind(function () { return get_object_vars($this); }, new Sub, Ent::class)());
t(fn() => Closure::bind(function ($o) { $o->id = 99; return $o->id; }, null, Ent::class)(new Ent));
t(function () { $e = new Sub; $h = function ($k, $v) { $this->$k = $v; }; $h->bindTo($e, get_class($e))('extra', 1); $h->bindTo($e, Ent::class)('id', 2); return (array) $e === null ? 0 : count((array) $e); });
t(fn() => Closure::bind(fn() => $this->p, new MyAO, MyAO::class)());
t(fn() => (fn() => $this->z)->call(new MyEx));
t(fn() => @Closure::bind(fn() => 1, new MyAO, ArrayObject::class) === null);
t(fn() => @Closure::bind(fn() => 1, new ArrayObject, ArrayObject::class) === null);
t(fn() => @Closure::bind(fn() => 1, new MyEx, 'Exception') === null);
t(fn() => (fn() => count($this))->call(new ArrayObject([1, 2, 3])));
t(fn() => @(fn() => $this->getMessage())->call(new MyEx('m')));
t(fn() => Closure::bind(fn() => get_class($this), new stdClass, null)());
t(fn() => @Closure::bind(fn() => 1, new stdClass, 'stdClass') === null);
t(fn() => @Closure::bind(fn() => 1, null, 'NoSuchClass') === null);
t(fn() => Closure::bind(fn() => 1, null, 'static')());
t(function () { Macro::macro('twice', function () { return $this->v * 2; }); Macro::macro('st', fn() => static::class); Macro::macro('plain', 'strtoupper'); return [(new Macro)->twice(), Macro::st(), (new Macro)->plain('a')]; });
t(fn() => (new Pipe)->run([fn($p, $n) => $n($p . 'a'), fn($p, $n) => $n($p . 'b')], 'x'));
t(fn() => (new Hook)->reg()->fire('1'));
t(function () { $h = new Hook; $h->add([new Hook, 'nope']); try { return $h->fire(1); } catch (Throwable $e) { return get_class($e) . ':' . $e->getMessage(); } });
t(function () { $f = function () { return static function () { return fn() => static::class; }; }; return Closure::bind($f, null, Sub::class)()()(); });
t(function () { $f = fn() => fn() => $this->id; return Closure::bind($f, new Ent, Ent::class)()(); });
t(function () { $o = new Ent; $r = (function () { return array_map(fn($k) => $this->$k, ['id', 'name']); })->call($o); return $r; });
t(function () { $o = new Sub; $c = function () { $a = [3, 1, 2]; usort($a, fn($x, $y) => $x <=> $y); return [$a, $this->id]; }; return $c->call($o); });
t(function () { $c = function () { return self::class; }; $d = $c->bindTo(null, new Ent); return $d(); });
t(function () { $c = Closure::bind(function () { return new static; }, null, Sub::class); return get_class($c()); });
t(function () { $c = function () { return get_class(); }; return @$c->bindTo(new Ent, Ent::class)(); });
t(function () { $c = function () { return get_called_class(); }; return $c->bindTo(new Sub, Ent::class)(); });
t(function () { $inst = (new ReflectionClass('Ent'))->newInstanceWithoutConstructor(); return Closure::bind(fn() => $this->id, $inst, 'Ent')(); });
t(function () { $a = new ArrayObject([3, 1, 2]); $a->uasort(fn($x, $y) => $x <=> $y); return array_values($a->getArrayCopy()); });
