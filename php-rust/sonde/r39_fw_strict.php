<?php
declare(strict_types=1);
function t($l, $f) { echo "#$l "; try { echo json_encode($f()), "\n"; } catch (\Throwable $e) { echo get_class($e), ': ', $e->getMessage(), "\n"; } }
class Money { public function __construct(public float|string $amount, public self|float|null $rate = null) {} }
class Box { public float|string $v = 0.0; public ?float $n = null; public int|float $w = 0; static float|string $s = 'x'; }
class Container { private array $b = []; function bind(string $id, Closure $f) { $this->b[$id] = $f; } function call(callable $c, array $p = []) { return call_user_func_array($c, $p); } function make(string $id, array $p = []) { return ($this->b[$id])(...$p); } }
class Svc { function __construct(public int $a = 1, public string $b = 'b', public array $opts = []) {} function run(int $x, int ...$rest) { return $x + array_sum($rest); } static function make(int $a = 0, string ...$tags) { return new static($a, implode(',', $tags)); } private function hidden($q = 'h') { return "hidden$q"; } function reach() { return $this->hidden(...); } }
class Sub extends Svc { function who() { return static::class; } }
class Pipeline { function through(array $pipes, $passable) { return array_reduce(array_reverse($pipes), fn($next, $pipe) => fn($p) => $pipe($p, $next), fn($p) => $p)($passable); } }
class Macro { static $m = []; static function macro($n, $f) { static::$m[$n] = $f; } function __call($n, $a) { return (static::$m[$n])->bindTo($this, static::class)(...$a); } static function __callStatic($n, $a) { return Closure::bind(static::$m[$n], null, static::class)(...$a); } private $secret = 's3'; }
class Hooks { static $h = []; static function add($t, $cb, $n = 1) { self::$h[$t][] = [$cb, $n]; } static function apply($t, $v, ...$a) { foreach (self::$h[$t] ?? [] as [$cb, $n]) { $v = call_user_func_array($cb, array_slice([$v, ...$a], 0, $n)); } return $v; } }
class Plugin { function __construct() { Hooks::add('title', [$this, 'title'], 2); Hooks::add('title', Closure::fromCallable([$this, 'priv'])); Hooks::add('title', $this->title(...), 2); } function title($t, $id = 0) { return "$t#$id"; } private function priv($t) { return strtoupper($t); } }
t(1, fn() => (new Money(5))->amount);
t(2, fn() => (new Money('5', 2))->rate);
t(3, function() { $b = new Box; $b->v = 3; $b->n = 4; $b->w = 5; return [$b->v, $b->n, $b->w]; });
t(4, function() { Box::$s = 7; return Box::$s; });
t(5, function() { $b = new Box; $r = &$b->v; $r = 3; return $b->v; });
t(6, function() { $c = new Container; return $c->call([new Svc, 'run'], ['x' => 1]); });
t(7, function() { $c = new Container; return $c->call([new Svc, 'run'], [1, 2, 3]); });
t(8, function() { $c = new Container; return $c->call('Svc::make', ['a' => 2])->a; });
t(9, function() { $c = new Container; return $c->call([Sub::class, 'make'], [3, 'x', 'y'])->who(); });
t(10, function() { $c = new Container; $c->bind('svc', fn(int $a = 0, string $b = '') => new Svc($a, $b)); return $c->make('svc', ['b' => 'named', 'a' => 4])->b; });
t(11, function() { $c = new Container; return $c->call(fn(int $a, int $b = 2) => $a + $b, ['b' => 5]); });
t(12, function() { $c = new Container; return $c->call([new Svc, 'run'], ['x' => '1']); });
t(13, function() { return (new Svc)->reach()('Z'); });
t(14, function() { return (new Pipeline)->through([fn($p, $n) => $n($p . 'a'), fn($p, $n) => $n($p . 'b')], 'x'); });
t(15, function() { Macro::macro('peek', function() { return $this->secret; }); return (new Macro)->peek(); });
t(16, function() { Macro::macro('cls', function() { return static::class; }); return Macro::cls(); });
t(17, function() { Macro::macro('sum', fn(int ...$n) => array_sum($n)); return (new Macro)->sum(1, 2, 3); });
t(18, function() { new Plugin; return Hooks::apply('title', 'post', 7); });
t(19, function() { return new Svc(...['b' => 'x', 'a' => 2])->b; });
t(20, function() { return new Svc(opts: ['k' => 1], a: 5)->opts; });
t(21, function() { return (new ReflectionClass('Svc'))->newInstanceArgs(['a' => 9])->a; });
t(22, function() { return (new ReflectionMethod('Svc', 'hidden'))->getClosure(new Sub)('R'); });
t(23, function() { return array_map((new Svc)->run(...), [1, 2], [3, 4]); });
t(24, function() { $f = Closure::bind(fn() => $this->secret, new Macro, Macro::class); return $f(); });
t(25, function() { $f = (fn() => get_class($this))->call(new Sub); return $f; });
t(26, function() { return Svc::make(tags: 'x'); });
t(27, function() { return (new Svc)->run(rest: 5, x: 1); });
t(28, function() { return (new Svc)->run(); });
t(29, function() { $ao = new ArrayObject(['a' => 1], ArrayObject::ARRAY_AS_PROPS); return [$ao->a, count($ao), $ao->getFlags()]; });
t(30, function() { return unserialize(serialize(new Svc(1, 'q', ['z' => [1, 2]])))->opts; });
t(31, function() { $o = new stdClass; $o->self = $o; $a = [&$o->x, &$o->x]; $o->x = 5; $s = serialize([$a, $a]); return strlen($s); });
t(32, function() { return (static fn() => isset($this))->bindTo(new Svc); });
t(33, function() { $s = new Sub; return [$s->who(), (new ReflectionFunction($s->who(...)))->getClosureCalledClass()->name]; });
t(34, function() { enum_exists('Nope'); return (function(float|string $x = 5) { return $x; })(); });
t(35, function() { return (function(self|float|null $x) { return $x; })->bindTo(null, Svc::class)(3); });
