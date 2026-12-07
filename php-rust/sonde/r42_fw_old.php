<?php
declare(strict_types=1);
function t($l, $f) { echo "#$l "; try { echo json_encode($f()); } catch (Throwable $e) { echo get_class($e), ':', $e->getMessage(), '@', $e->getLine(); } echo "\n"; }

enum Suit: string { case H = 'h'; case S = 's'; const D = self::H; static function make(string $v): self { return self::from($v); } function label(): string { return ucfirst($this->value); } }
#[Attribute] class Route { function __construct(public string $path, public array $methods = ['GET']) {} }
class Money { function __construct(public readonly int|float $amount, public readonly string $cur = 'EUR') {} function with(int|float $a): static { return new static($a, $this->cur); } }
class Price { public float|string $v = 0.0; public ?float $n = null; function __construct(public float|null $p = null) {} }
class Container { private $b = []; function bind(string $id, Closure $f) { $this->b[$id] = $f; }
  function make(string $id, array $params = []) { return ($this->b[$id])(...$params); }
  function call(callable $c, array $params = []) { return call_user_func_array($c, $params); } }
class Svc { function __construct(private string $name = 'svc', private int $n = 1) {} function hello(string $who, string $greet = 'hi'): string { return "$greet $who from {$this->name}{$this->n}"; }
  static function create(string $name, int $n = 2): static { return new static($name, $n); }
  #[\Deprecated('use hello')] function old(string $w): string { return $this->hello($w); }
  #[Route('/x', methods: ['POST'])] function routed() { return 'r'; }
  private function secret($k = 'k') { return "secret:$k"; } }
function fvt(array $o = [], string ...$tags) { return [$o, $tags]; }
class Node { public $children = []; public $parent; public $name; function __construct($n) { $this->name = $n; } function __sleep() { return ['name', 'children', 'parent']; } }
class Macro { static $macros = []; static function macro($n, Closure $f) { static::$macros[$n] = $f; } function __call($n, $a) { return static::$macros[$n]->bindTo($this, static::class)(...$a); } static function __callStatic($n, $a) { return Closure::bind(static::$macros[$n], null, static::class)(...$a); } public $v = 'mv'; }
t(1, fn() => [Suit::from('h')->label(), Suit::tryFrom('x'), Suit::make('s')->name, Suit::D->value, array_map(fn($c) => $c->name, Suit::cases())]);
t(2, fn() => call_user_func_array([Suit::class, 'from'], ['value' => 's'])->name);
t(3, function() { $m = new Money(5); $m2 = $m->with(2.5); return [$m->amount, $m2->amount, $m2->cur]; });
t(4, function() { $p = new Price(3); $p->v = 4; $p->n = 7; return [var_export($p->p, true), var_export($p->v, true), var_export($p->n, true)]; });
t(5, function() { $c = new Container; $c->bind('svc', fn(string $name = 'd', int $n = 0) => new Svc($name, $n)); return [$c->make('svc', ['n' => 5])->hello('w'), $c->make('svc', ['x', 7])->hello(greet: 'yo', who: 'z'), $c->call([new Svc, 'hello'], ['greet' => 'hey', 'who' => 'me']), $c->call('Svc::create', ['n' => 9, 'name' => 'st'])->hello('q')]; });
t(6, function() { set_error_handler(function($n, $s) { echo "[$s]"; return true; }); try { return (new Svc)->old('w'); } finally { restore_error_handler(); } });
t(7, function() { $r = (new ReflectionMethod(Svc::class, 'routed'))->getAttributes()[0]; $i = $r->newInstance(); return [$r->getName(), $r->getArguments(), $i->path, $i->methods]; });
t(8, function() { $m = new ReflectionMethod(Svc::class, 'secret'); return [$m->invoke(new Svc, 'x'), $m->getClosure(new Svc)('y'), (fn() => $this->secret())->call(new Svc)]; });
t(9, function() { $a = new Node('a'); $b = new Node('b'); $a->children[] = $b; $b->parent = $a; $shared = [1]; $a->children[] = &$shared; $u = unserialize(serialize($a)); return [$u->name, $u->children[0]->parent === $u, $u->children[0]->name]; });
t(10, function() { Macro::macro('shout', function($s) { return strtoupper($s) . (isset($this) ? $this->v : 'static'); }); return [(new Macro)->shout('a'), Macro::shout('b')]; });
t(11, function() { $f = strlen(...); $g = (new Svc)->hello(...); $h = Svc::create(...); return [$f('abc'), $g('w'), $h('n')->hello('q'), (new ReflectionFunction($g))->getName()]; });
t(12, function() { $ao = new ArrayObject(['b' => 2, 'a' => 1], ArrayObject::ARRAY_AS_PROPS); $ao->c = 3; $ao->ksort(); return [$ao->getArrayCopy(), count($ao), $ao->a, isset($ao['zz']), iterator_to_array($ao->getIterator())]; });
t(13, function() { $f = function(int $a, int ...$rest) { return [$a, $rest, func_num_args()]; }; return [$f(1), $f(1, 2, 3), $f(...[1, 2]), call_user_func_array($f, [1, 'x' => 2])]; });
t(14, function() { $f = fn(float $x) => $x; try { return $f(1); } catch (TypeError $e) { return 'TE'; } });
t(15, function() { $f = fn(int $x) => $x; try { return $f('1'); } catch (TypeError $e) { return 'TE'; } });
t(16, function() { $o = new class { public function __invoke($a, $b = 'B') { return "$a$b"; } }; return [$o('x'), call_user_func_array($o, ['b' => 'q', 'a' => 'p']), array_map($o, ['m', 'n'])]; });
t(17, function() { $hooks = []; $add = function($tag, $cb, $prio = 10) use (&$hooks) { $hooks[$tag][$prio][] = $cb; }; $apply = function($tag, $val, ...$args) use (&$hooks) { ksort($hooks[$tag]); foreach ($hooks[$tag] as $cbs) { foreach ($cbs as $cb) { $val = call_user_func_array($cb, array_merge([$val], $args)); } } return $val; }; $add('t', fn($v, $x) => $v . $x); $add('t', 'strtoupper', 5); $add('t', [new Svc, 'hello'], 20); return $apply('t', 'v', 'x'); });
t(18, function() { $c = Closure::fromCallable([new Svc('n'), 'hello']); $b = Closure::bind(fn() => $this->name . $this->n, new Svc('zz', 3), Svc::class); return [$c('w'), $b()]; });
t(19, function() { $r = new ReflectionFunction(function(int $a, $b = 5, ...$c) {}); return array_map(fn($p) => [$p->getName(), $p->isOptional(), $p->isVariadic()], $r->getParameters()); });
t(20, function() { $s = static fn() => isset($this); $x = new class { function m() { return (static fn() => get_class())(); } }; return [$s(), strlen($x->m()) > 5]; });
t(21, function() { return [fvt(tags: 'a'), fvt(['x'], 'p', 'q')]; });
t(22, function() { try { return (new Svc)->hello(greet: 'x'); } catch (ArgumentCountError $e) { return $e->getMessage(); } });
t(23, function() { try { return (new Svc)->hello('a', nope: 1); } catch (Error $e) { return $e->getMessage(); } });
t(24, function() { $u = (object) ['a' => 1]; $w = WeakReference::create($u); $m = new WeakMap; $m[$u] = 5; return [$w->get() === $u, count($m), $m[$u]]; });
t(25, function() { return [json_encode(new Money(1.5)), (string) new class { function __toString(): string { return 'ts'; } }, sprintf('%05.1f|%s', 3.14159, true)]; });
