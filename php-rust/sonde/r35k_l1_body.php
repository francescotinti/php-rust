<?php
set_error_handler(function ($n, $s) { echo "[E$n:$s]"; return true; });
function cc($f) { if (!$f instanceof Closure) return json_encode($f); $r = new ReflectionFunction($f); return $r->getName() . '|' . ($r->getClosureCalledClass()?->name ?? 'null') . '/' . ($r->getClosureScopeClass()?->name ?? 'null') . '/' . ($r->getClosureThis() ? get_class($r->getClosureThis()) : 'null') . '/' . json_encode($r->isStatic()); }
function t($l, $f) { echo "#$l "; try { echo json_encode($f()), "\n"; } catch (\Throwable $e) { echo get_class($e), ': ', $e->getMessage(), "\n"; } }

class G { private function gp() { return 'G.gp'; } public function who() { return 'G.who/' . static::class; } static function sw() { return 'G.sw/' . static::class; } protected $pp = 'G.pp'; }
class A extends G { private $x = 'A.x'; private static $sx = 'A.sx'; const K = 'A.K';
  private function gp() { return 'A.gp'; } public function who() { return 'A.who>' . parent::who(); } static function sw() { return 'A.sw>' . parent::sw(); }
  function body($k) { switch ($k) {
    case 'par': return parent::who();
    case 'self': return self::who();
    case 'static': return static::who();
    case 'this': return $this->who();
    case 'gp': return $this->gp();
    case 'x': return $this->x . self::$sx . static::K . self::K;
    case 'cls': return [__CLASS__, self::class, static::class, get_class($this), get_class(), get_called_class(), get_parent_class()];
    case 'fn': return (fn() => [$this->gp(), self::class, static::class, $this->x])();
    case 'sfn': return (static fn() => [self::class, static::class, self::$sx])();
    case 'clos': $f = function () { return [$this->gp(), get_class(), static::class]; }; return [$f(), cc($f)];
    case 'fcc': $f = $this->gp(...); return [$f(), cc($f)];
    case 'fcc2': $f = self::gp(...); return [$f(), cc($f)];
    case 'fcc3': $f = static::who(...); return [$f(), cc($f)];
    case 'fc': $f = Closure::fromCallable([$this, 'gp']); return [$f(), cc($f)];
    case 'fcs': $f = Closure::fromCallable('self::sw'); return [$f(), cc($f)];
    case 'cuf': return [call_user_func([$this, 'gp']), call_user_func('static::sw'), call_user_func([$this, 'parent::who']), call_user_func('A::sw'), call_user_func(['G', 'sw'])];
    case 'map': return array_map([$this, 'gp'], [1]);
    case 'new': return [get_class(new static), get_class(new self), get_class(new parent)];
    case 'sw': return [self::sw(), static::sw(), parent::sw(), G::sw(), A::sw()];
    case 'gwho': return [G::who(), A::who()];
    case 'args': return [func_get_args(), func_num_args()];
    case 'bt': $b = debug_backtrace(); return [$b[0]['function'], $b[0]['class'] ?? null, $b[0]['type'] ?? null, isset($b[0]['object']) ? get_class($b[0]['object']) : null, $b[1]['function'] ?? null, $b[1]['class'] ?? null];
    case 'throw': throw new RuntimeException('boom');
    case 'gen': return iterator_to_array((function () { yield static::class; yield $this->gp(); yield get_class(); })());
    case 'rm': return (new ReflectionMethod($this, 'gp'))->class;
    case 'rm2': $c = (new ReflectionMethod('G', 'gp'))->getClosure($this); return [$c(), cc($c)];
    case 'isc': return [is_callable([$this, 'gp']), is_callable('self::gp'), method_exists($this, 'gp'), is_callable([$this, 'nope'])];
    case 'prop': return [$this->pp, property_exists($this, 'x'), isset($this->x)];
    case 'bind': $f = Closure::bind(fn() => $this->x, $this, self::class); return $f();
    case 'unbound': $f = function () { return static::class . '/' . get_class(); }; return [$f->bindTo(null)(), Closure::bind($f, null, static::class)()];
    case 'inst': return [$this instanceof self, $this instanceof static, $this instanceof B];
  } }
  static function sbody($k) { switch ($k) {
    case 'cls': return [__CLASS__, self::class, static::class, get_class(), get_called_class(), get_parent_class()];
    case 'sw': return [self::sw(), static::sw(), parent::sw()];
    case 'new': return [get_class(new static), get_class(new self)];
    case 'fn': return (fn() => [self::class, static::class, self::$sx])();
    case 'fcc': $f = static::sw(...); return [$f(), cc($f)];
    case 'fcc2': $f = self::sbody(...); return [$f('cls'), cc($f)];
    case 'cuf': return [call_user_func('static::sw'), call_user_func([static::class, 'sw']), call_user_func('self::sw')];
    case 'bt': $b = debug_backtrace(); return [$b[0]['function'], $b[0]['class'] ?? null, $b[0]['type'] ?? null];
  } }
}
class B extends A { private $x = 'B.x'; private static $sx = 'B.sx'; const K = 'B.K'; private function gp() { return 'B.gp'; } public function who() { return 'B.who>' . parent::who(); } static function sw() { return 'B.sw>' . parent::sw(); } function body($k) { return 'B.body'; } static function sbody($k) { return 'B.sbody'; } }
$i = 0;
$ks = ['par', 'self', 'static', 'this', 'gp', 'x', 'cls', 'fn', 'sfn', 'clos', 'fcc', 'fcc2', 'fcc3', 'fc', 'map', 'new', 'sw', 'gwho', 'args', 'bt', 'gen', 'rm', 'rm2', 'isc', 'prop', 'bind', 'unbound', 'inst'];
foreach (['a' => new A, 'b' => new B] as $on => $o) foreach ($ks as $k) {
  t(++$i . "[getClosure $on body($k)]", fn() => (new ReflectionMethod('A', 'body'))->getClosure($o)($k, 'extra'));
  t(++$i . "[invoke $on body($k)]", fn() => (new ReflectionMethod('A', 'body'))->invoke($o, $k, 'extra'));
  t(++$i . "[getClosure cuf $on body($k)]", fn() => call_user_func((new ReflectionMethod('A', 'body'))->getClosure($o), $k));
  t(++$i . "[getClosure bindTo(B) $on body($k)]", fn() => (new ReflectionMethod('A', 'body'))->getClosure($o)->bindTo(new B)($k));
  t(++$i . "[getClosure call(B) $on body($k)]", fn() => (new ReflectionMethod('A', 'body'))->getClosure($o)->call(new B, $k));
}
foreach (['cls', 'sw', 'new', 'fn', 'fcc', 'fcc2', 'cuf', 'bt'] as $k) {
  t(++$i . "[static getClosure() sbody($k)]", fn() => (new ReflectionMethod('A', 'sbody'))->getClosure()($k));
  t(++$i . "[static getClosure(b) sbody($k)]", fn() => (new ReflectionMethod('A', 'sbody'))->getClosure(new B)($k));
  t(++$i . "[static RM(B)->getClosure sbody($k)]", fn() => (new ReflectionMethod('B', 'sbody'))->getClosure()($k));
  t(++$i . "[static invoke sbody($k)]", fn() => (new ReflectionMethod('A', 'sbody'))->invoke(null, $k));
  t(++$i . "[static bind scope B sbody($k)]", function () use ($k) { $c = (new ReflectionMethod('A', 'sbody'))->getClosure(); $d = @$c->bindTo(null, 'B'); return $d ? $d($k) : 'null'; });
}
t(++$i . '[throw trace]', function () { try { (new ReflectionMethod('A', 'body'))->getClosure(new B)('throw'); } catch (Exception $e) { $t = $e->getTrace()[0]; return [$t['function'], $t['class'] ?? null, $t['type'] ?? null, $t['args'] ?? null, $e->getLine() > 0]; } });
t(++$i . '[throw trace invoke]', function () { try { (new ReflectionMethod('A', 'body'))->invoke(new B, 'throw'); } catch (Exception $e) { $t = $e->getTrace()[0]; return [$t['function'], $t['class'] ?? null, $t['type'] ?? null, $t['args'] ?? null]; } });
