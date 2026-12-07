<?php
function t($l, $f) { echo "#$l "; try { $r = $f(); echo is_object($r) && !($r instanceof JsonSerializable) ? get_class($r) : json_encode($r), "\n"; } catch (\Throwable $e) { echo get_class($e), ': ', $e->getMessage(), ' @', $e->getLine(), "\n"; } }
set_error_handler(function($n,$s,$f,$l){ echo "[E$n:$s]"; return true; });

class P { private $sec = 'psec'; protected $pro = 'ppro'; public function pub() { return 'pub:' . static::class; } protected function prot() { return 'prot:' . static::class; } private function priv() { return 'priv:' . self::class; }
  static function st() { return 'st:' . static::class; } function mk($n) { return match ($n) { 'pub' => $this->pub(...), 'priv' => $this->priv(...), 'prot' => $this->prot(...) }; } function mkArr($n) { return Closure::fromCallable([$this, $n]); } function selfc() { return self::priv(...); } function stc() { return static::st(...); }
  function cb() { return array_map($this->priv(...), [1]); } function us() { $a = [3, 1, 2]; usort($a, static::cmp(...)); return $a; } static function cmp($a, $b) { return $a <=> $b; } }
class Q extends P { private function priv() { return 'Qpriv'; } function qmk() { return $this->prot(...); } static function st() { return 'Qst:' . static::class; } }
class U { public $v = 'uv'; }
class M { function __call($n, $a) { return "call:$n:" . json_encode($a); } static function __callStatic($n, $a) { return "cs:$n:" . json_encode($a); } function ic() { return $this->nope(...); } function sc() { return self::nope(...); } static function ss() { return static::nope(...); } }
trait TT { function tm() { return 'tm:' . self::class . ':' . static::class; } static function ts() { return UT::tm2(...); } static function tm2() { return 'tm2:' . static::class; } function tc() { return $this->tm(...); } }
class UT { use TT { tm as protected alias; } function al() { return $this->alias(...); } }
enum En: string { case A = 'a'; case B = 'b'; function lab() { return 'lab:' . $this->value; } function c() { return $this->lab(...); } static function sc() { return self::from(...); } static function all() { return array_map(fn($c) => $c->lab(), self::cases()); } }
function rf($c) { $r = new ReflectionFunction($c); return [$r->getName(), $r->getClosureScopeClass()?->name, is_object($r->getClosureThis()) ? get_class($r->getClosureThis()) : null, $r->isStatic()]; }

t(1, fn() => (new P)->mk('pub')());
t(2, fn() => (new Q)->mk('pub')());
t(3, fn() => (new P)->mk('priv')());
t(4, fn() => (new Q)->mk('priv')());
t(5, fn() => (new Q)->qmk()());
t(6, fn() => (new P)->mkArr('priv')());
t(7, fn() => (new Q)->selfc()());
t(8, fn() => (new Q)->stc()());
t(9, fn() => (new P)->cb());
t(10, fn() => (new Q)->us());
t(11, fn() => rf((new Q)->mk('pub')));
t(12, fn() => rf((new Q)->stc()));
t(13, fn() => rf(P::st(...)));
t(14, fn() => (new P)->priv(...));
t(15, fn() => (new P)->prot(...));
t(16, fn() => P::pub(...));
t(17, fn() => Closure::fromCallable('P::pub'));
t(18, fn() => Closure::fromCallable([new P, 'priv']));
t(19, fn() => Closure::fromCallable('P::nope'));
t(20, fn() => (new M)->ic()(1, 2));
t(21, fn() => (new M)->sc()(1));
t(22, fn() => M::ss()(3));
t(23, fn() => (new M)->zz(...)(...['k' => 1]));
t(24, fn() => M::zz(...)(4));
t(25, fn() => rf((new M)->ic()));
t(26, fn() => (new UT)->tc()());
t(27, fn() => (new UT)->al()());
t(28, fn() => UT::ts()());
t(29, fn() => En::A->c()());
t(30, fn() => En::sc()('b')->name);
t(31, fn() => En::all());
t(32, fn() => (new P)->mk('pub')->bindTo(new Q)());
t(33, fn() => (new P)->mk('pub')->bindTo(new U));
t(34, fn() => (new P)->mk('pub')->bindTo(null));
t(35, fn() => (new P)->mk('pub')->bindTo(new P, Q::class));
t(36, fn() => P::st(...)->bindTo(new P));
t(37, fn() => P::st(...)->bindTo(null, Q::class));
t(38, fn() => (new P)->mk('priv')->call(new Q));
t(39, fn() => Closure::bind(fn() => $this->sec, new P, P::class)());
t(40, fn() => Closure::bind(fn() => $this->sec, new Q, P::class)());
t(41, fn() => (fn() => $this->pro)->call(new Q));
t(42, fn() => Closure::bind(static fn() => static::class, null, Q::class)());
t(43, fn() => Closure::bind(static fn() => 1, new P));
t(44, fn() => (static fn() => 1)->bindTo(new P));
t(45, fn() => Closure::bind(fn() => 1, new ArrayObject([]), ArrayObject::class));
