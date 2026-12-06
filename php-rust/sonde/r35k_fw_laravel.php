<?php
set_error_handler(function ($n, $s) { echo "[E$n:$s]"; return true; });
function cc($f) { if (!$f instanceof Closure) return json_encode($f); $r = new ReflectionFunction($f); return $r->getName() . '|' . ($r->getClosureCalledClass()?->name ?? 'null') . '/' . ($r->getClosureScopeClass()?->name ?? 'null') . '/' . ($r->getClosureThis() ? get_class($r->getClosureThis()) : 'null') . '/' . json_encode($r->isStatic()); }
function t($l, $f) { echo "#$l "; try { echo json_encode($f()), "\n"; } catch (\Throwable $e) { echo get_class($e), ': ', $e->getMessage(), "\n"; } }

trait Macroable { protected static $macros = []; static function macro($n, $m) { static::$macros[$n] = $m; }
  static function mixin($mixin) { foreach ((new ReflectionClass($mixin))->getMethods(ReflectionMethod::IS_PUBLIC | ReflectionMethod::IS_PROTECTED) as $m) { static::macro($m->name, $m->invoke($mixin)); } }
  static function hasMacro($n) { return isset(static::$macros[$n]); }
  static function __callStatic($n, $a) { if (!static::hasMacro($n)) throw new BadMethodCallException("Method " . static::class . "::$n does not exist."); $m = static::$macros[$n]; if ($m instanceof Closure) $m = $m->bindTo(null, static::class); return $m(...$a); }
  function __call($n, $a) { if (!static::hasMacro($n)) throw new BadMethodCallException("Method " . static::class . "::$n does not exist."); $m = static::$macros[$n]; if ($m instanceof Closure) $m = $m->bindTo($this, static::class); return $m(...$a); } }
class Str { use Macroable; private static $salt = 's'; private $inner = 'in'; static function up($s) { return strtoupper($s); } }
class Coll { use Macroable; protected $items; function __construct($i = []) { $this->items = $i; } function map(callable $f) { return new static(array_map($f, $this->items)); } function all() { return $this->items; } protected function priv() { return 'priv' . count($this->items); } }
class SubColl extends Coll { }
class Mixin { function twice() { return function () { return array_merge($this->items, $this->items); }; } protected function cls() { return fn() => static::class . '/' . self::class . '/' . get_class($this); } function st() { return static function ($x = 1) { return static::class . $x; }; } }
class Container { private $b = []; function bind($k, $f) { $this->b[$k] = $f; } function make($k) { return isset($this->b[$k]) ? ($this->b[$k])($this) : $this->build($k); }
  function build($c) { $r = new ReflectionClass($c); $k = $r->getConstructor(); if (!$k) return new $c; $deps = []; foreach ($k->getParameters() as $p) { $t = $p->getType(); if ($t && !$t->isBuiltin()) $deps[] = $this->make($t->getName()); elseif ($p->isDefaultValueAvailable()) $deps[] = $p->getDefaultValue(); else throw new RuntimeException("Unresolvable $p->name"); } return $r->newInstanceArgs($deps); }
  function call($cb, array $params = []) { if (is_string($cb) && str_contains($cb, '@')) { [$c, $m] = explode('@', $cb); $cb = [$this->make($c), $m]; } $r = is_array($cb) ? new ReflectionMethod($cb[0], $cb[1]) : new ReflectionFunction($cb instanceof Closure ? $cb : Closure::fromCallable($cb)); $args = [];
    foreach ($r->getParameters() as $p) { if (array_key_exists($p->name, $params)) $args[$p->name] = $params[$p->name]; elseif (($t = $p->getType()) && !$t->isBuiltin()) $args[$p->name] = $this->make($t->getName()); elseif ($p->isDefaultValueAvailable()) $args[$p->name] = $p->getDefaultValue(); } return call_user_func_array($cb, $args); } }
class Logger { public $l = []; function log($m) { $this->l[] = $m; return count($this->l); } }
class Svc { function __construct(public Logger $lg, public $name = 'svc') {} function handle(Logger $lg, $id, $opt = 'o') { return [get_class($lg), $id, $opt, $this->name]; } static function sh($id, Logger $lg) { return "sh$id" . static::class; } private function hidden($id) { return "h$id"; } function __invoke($id = 0, ...$rest) { return ['inv', $id, $rest]; } }
class Pipeline { private $pipes = []; private $pass; function send($p) { $this->pass = $p; return $this; } function through($p) { $this->pipes = $p; return $this; }
  function then(Closure $dest) { $p = array_reduce(array_reverse($this->pipes), $this->carry(), fn($x) => $dest($x)); return $p($this->pass); }
  protected function carry() { return function ($stack, $pipe) { return function ($passable) use ($stack, $pipe) { if (is_callable($pipe)) return $pipe($passable, $stack); if (is_string($pipe)) { [$n, $par] = array_pad(explode(':', $pipe, 2), 2, null); $pipe = new $n; $params = array_merge([$passable, $stack], $par ? explode(',', $par) : []); } else $params = [$passable, $stack]; return method_exists($pipe, 'handle') ? $pipe->handle(...$params) : $pipe(...$params); }; }; } }
class Trim { function handle($s, $next) { return $next(trim($s)); } } class Wrap { function handle($s, $next, $l = '[', $r = ']') { return $l . $next($s) . $r; } } class Inv { function __invoke($s, $next) { return $next($s . '!'); } static function st($s, $next) { return $next("st$s"); } }
$i = 0;
Str::macro('snake', function ($s) { return strtolower($s) . static::class . self::$salt; });
Str::macro('arrow', fn($s) => self::up($s) . static::$salt);
Str::macro('stat', static fn($s) => static::class . $s);
Str::macro('inst', function () { return $this->inner . get_class($this); });
Str::macro('callable', 'strrev');
Str::macro('arr', [Str::class, 'up']);
Str::macro('fcc', Str::up(...));
Str::macro('mclos', Closure::fromCallable([new Logger, 'log']));
t(++$i . '[macro static snake]', fn() => Str::snake('AB'));
t(++$i . '[macro static arrow]', fn() => Str::arrow('ab'));
t(++$i . '[macro static stat]', fn() => Str::stat('x'));
t(++$i . '[macro inst snake]', fn() => (new Str)->snake('AB'));
t(++$i . '[macro inst inst]', fn() => (new Str)->inst());
t(++$i . '[macro inst stat]', fn() => (new Str)->stat('q'));
t(++$i . '[macro static inst]', fn() => Str::inst());
t(++$i . '[macro callable]', fn() => [Str::callable('abc'), (new Str)->callable('abc'), Str::arr('q'), (new Str)->arr('q')]);
t(++$i . '[macro fcc static]', fn() => Str::fcc('q'));
t(++$i . '[macro fcc inst]', fn() => (new Str)->fcc('q'));
t(++$i . '[macro mclos static]', fn() => Str::mclos('q'));
t(++$i . '[macro mclos inst]', fn() => (new Str)->mclos('q'));
t(++$i . '[macro missing]', fn() => Str::nope());
t(++$i . '[macro missing inst]', fn() => (new Str)->nope());
Coll::mixin(new Mixin);
t(++$i . '[mixin twice]', fn() => (new Coll([1, 2]))->twice());
t(++$i . '[mixin cls]', fn() => (new SubColl([1]))->cls());
t(++$i . '[mixin st]', fn() => [(new SubColl)->st(), Coll::st(5), SubColl::st()]);
t(++$i . '[mixin twice static]', fn() => Coll::twice());
Coll::macro('privCall', function () { return $this->priv() . '/' . static::class; });
t(++$i . '[macro priv]', fn() => (new SubColl([1, 2, 3]))->privCall());
t(++$i . '[map fcc]', fn() => (new Coll(['a', 'b']))->map(Str::up(...))->all());
t(++$i . '[map strtoupper]', fn() => (new SubColl(['a']))->map('strtoupper')->all());
$c = new Container; $c->bind('Logger', function ($c) { static $l; return $l ??= new Logger; });
t(++$i . '[build Svc]', fn() => [get_class($s = $c->make('Svc')), get_class($s->lg), $s->name]);
t(++$i . '[call Svc@handle]', fn() => $c->call('Svc@handle', ['id' => 7]));
t(++$i . '[call Svc@handle opt]', fn() => $c->call('Svc@handle', ['opt' => 'z', 'id' => 8]));
t(++$i . '[call Svc@handle missing]', fn() => $c->call('Svc@handle', []));
t(++$i . '[call array static]', fn() => $c->call(['Svc', 'sh'], ['id' => 3]));
t(++$i . '[call string static]', fn() => $c->call('Svc::sh', ['id' => 4]));
t(++$i . '[call closure]', fn() => $c->call(function (Logger $l, $x = 'dx') { return $l->log($x); }, []));
t(++$i . '[call closure named]', fn() => $c->call(fn(Logger $l, $x) => get_class($l) . $x, ['x' => 'px']));
t(++$i . '[call fcc method]', fn() => $c->call($c->make('Svc')->handle(...), ['id' => 5]));
t(++$i . '[call invokable]', fn() => $c->call($c->make('Svc'), ['id' => 6]));
t(++$i . '[call hidden]', fn() => $c->call([$c->make('Svc'), 'hidden'], ['id' => 1]));
t(++$i . '[call unknown name]', fn() => call_user_func_array([$c->make('Svc'), 'handle'], ['lg' => new Logger, 'idx' => 1]));
t(++$i . '[pipeline]', fn() => (new Pipeline)->send('  hi ')->through(['Trim', 'Wrap:<,>', new Inv, 'Inv::st', [new Inv, '__invoke'], fn($s, $n) => $n($s . '?'), Inv::st(...)])->then(fn($x) => strtoupper($x)));
t(++$i . '[pipeline empty]', fn() => (new Pipeline)->send('x')->through([])->then(fn($x) => $x . 'd'));
// tap / higher order / when
function tap($v, $cb = null) { $cb($v); return $v; }
t(++$i . '[tap method closure]', function () { $l = new Logger; tap('m1', $l->log(...)); tap('m2', [$l, 'log']); tap('m3', Closure::fromCallable([$l, 'log'])); tap('m4', (new ReflectionMethod($l, 'log'))->getClosure($l)); return $l->l; });
t(++$i . '[once static cache]', function () { $f = function () { static $n = 0; return ++$n; }; $g = $f->bindTo(new Logger); $h = Closure::bind($f, null, Logger::class); return [$f(), $f(), $g(), $h(), $g()]; });
