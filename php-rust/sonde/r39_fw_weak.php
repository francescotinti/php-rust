<?php
function t($l, $f) { echo "#$l "; try { echo json_encode($f()), "\n"; } catch (\Throwable $e) { echo get_class($e), ': ', $e->getMessage(), "\n"; } }
enum Suit: string { case H = 'h'; case S = 's'; static function pick(string $v = 'h') { return self::from($v); } function label() { return ucfirst($this->name); } const D = self::H; }
abstract class Model { protected static array $booted = []; protected array $attr = []; static function boot() { return static::$booted[static::class] ??= static::class; } function __get($k) { return $this->attr[$k] ?? null; } function __set($k, $v) { $this->attr[$k] = $v; } static function create(array $a = []) { $m = new static; foreach ($a as $k => $v) { $m->$k = $v; } return $m; } function __call($m, $a) { return static::class . "->$m(" . implode(',', $a) . ')'; } static function __callStatic($m, $a) { return (new static)->$m(...$a); } }
class User extends Model { function getName() { return Model::boot() . ':' . parent::boot() . ':' . self::boot(); } }
class Post extends Model { }
trait Countable2 { private $c = 0; function inc(int $by = 1) { $this->c += $by; return $this; } function get() { return $this->c; } static function mk() { return new self; } }
class Counter { use Countable2 { inc as protected pinc; get as public value; } function bump() { return $this->pinc(by: 2)->value(); } }
class Ev { private $l = []; function on(string $e, callable $cb, int $prio = 0) { $this->l[$e][$prio][] = $cb; } function fire(string $e, ...$a) { $r = []; krsort($this->l[$e]); foreach ($this->l[$e] as $cbs) { foreach ($cbs as $cb) { $r[] = $cb(...$a); } } return $r; } }
class Sub2 { function handle($x, $y = 'd') { return "h$x$y"; } static function sh($x) { return "s$x"; } function __invoke($x) { return "i$x"; } }
function &refret(array &$a) { return $a[0]; }
#[\Deprecated("use nf")] function of(int $x = 1) { return $x; }
function gen(int $n, string ...$tags) { foreach ($tags as $t) { yield $t => $n++; } return $n; }
t(1, fn() => Suit::pick('s')->label());
t(2, fn() => Suit::from(value: 'h')->name);
t(3, fn() => Suit::tryFrom('x'));
t(4, fn() => call_user_func_array([Suit::class, 'from'], ['value' => 's'])->name);
t(5, fn() => array_map(Suit::from(...), ['h', 's']));
t(6, fn() => (new User)->getName());
t(7, fn() => [User::boot(), Post::boot(), Model::boot()]);
t(8, fn() => User::create(['name' => 'n', 'age' => 3])->name);
t(9, fn() => User::findBy('a', 1));
t(10, fn() => (new Post)->scope(x: 1));
t(11, fn() => (new Counter)->bump());
t(12, fn() => Counter::mk()->inc(5)->get());
t(13, function() { $e = new Ev; $s = new Sub2; $e->on('a', [$s, 'handle']); $e->on('a', 'Sub2::sh', 5); $e->on('a', $s, -1); $e->on('a', $s->handle(...), 2); return $e->fire('a', 'X'); });
t(14, function() { $e = new Ev; $e->on('a', fn(...$a) => count($a)); return $e->fire('a', ...['p' => 1, 'q' => 2]); });
t(15, function() { $a = [1, 2]; $r = &refret($a); $r = 9; return $a; });
t(16, function() { return @of(3); });
t(17, function() { set_error_handler(fn($n, $s) => print("[$s]")); $r = of(); restore_error_handler(); return $r; });
t(18, function() { $g = gen(1, 'a', 'b'); $r = iterator_to_array($g); return [$r, $g->getReturn()]; });
t(19, function() { return iterator_to_array(gen(tags: 'z', n: 4)); });
t(20, function() { return iterator_to_array(gen()); });
t(21, function() { return iterator_to_array(gen(...['n' => 2, 'x' => 'y'])); });
t(22, function() { $f = function($a, $b = 2, ...$c) { return func_get_args(); }; return $f(1, ...[3, 4, 5]); });
t(23, function() { $f = function($a, $b = 2) { return func_num_args(); }; return call_user_func_array($f, ['b' => 1, 'a' => 2]); });
t(24, function() { function byr(array &$a, $v) { $a[] = $v; return count($a); } $x = []; call_user_func_array('byr', [&$x, 1]); byr($x, 2); return $x; });
t(25, function() { $o = new ArrayObject([3, 1, 2]); $o->uasort(fn($a, $b) => $a <=> $b); return array_values($o->getArrayCopy()); });
t(26, function() { return (new ArrayObject([1], 0, 'ArrayIterator'))->getIterator()::class; });
t(27, function() { return get_class(new class extends ArrayObject { function __construct() { parent::__construct([1, 2], self::ARRAY_AS_PROPS); } }) !== ''; });
t(28, function() { $c = function() { return get_class(); }; return Closure::bind($c, null, User::class)(); });
t(29, function() { $c = fn() => static::class; return Closure::bind($c, new Post, Model::class)(); });
t(30, function() { return (new ReflectionMethod('Sub2::handle'))->getClosure(new Sub2)(...['y' => 'Y', 'x' => 'X']); });
t(31, function() { $m = new ReflectionMethod('Counter', 'pinc'); return $m->getClosure(new Counter)(3)->value(); });
t(32, function() { usort($a = [[2, 'b'], [1, 'a']], Sub2::sh(...)); return 1; });
t(33, function() { return array_map([new Sub2, 'handle'], ['a', 'b'], ['c', 'd']); });
t(34, function() { return (new Sub2)->handle(...['y' => 1], ...[2]); });
t(35, function() { return Suit::D->label() . Suit::pick(...)('s')->value; });
