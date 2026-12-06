<?php
set_error_handler(function ($n, $s) { echo "[E$n:$s]"; return true; });
function cc($f) { $r = new ReflectionFunction($f); return ($r->getClosureCalledClass()?->name ?? 'null') . '/' . ($r->getClosureScopeClass()?->name ?? 'null') . '/' . ($r->getClosureThis() ? get_class($r->getClosureThis()) : 'null') . '/' . json_encode($r->isStatic()); }
function t($l, $f) { echo "#$l "; try { echo json_encode($f()), "\n"; } catch (\Throwable $e) { echo get_class($e), ': ', $e->getMessage(), "\n"; } }

trait T { function tm() { return 'tm:' . static::class; } static function ts() { return 'ts:' . static::class; } private function tp() { return 'tp'; }
  function mk1() { return Closure::fromCallable([self::class, 'tm']); } function mk2() { return Closure::fromCallable([static::class, 'ts']); } function mk3() { return $this->tp(...); } function mk4() { return Closure::fromCallable([$this, 'tp']); } static function mk5() { return Closure::fromCallable(self::class . '::ts'); } static function mk6() { return Closure::fromCallable([static::class, 'tm']); } }
class A { use T { tm as tm2; ts as protected ts2; } 
  public $hk { get => $this->tm(...); }
  function __get($n) { return Closure::fromCallable([$this, $n]); } function __toString() { return (self::tm(...))(); } function __destruct() { }
  function viaInc() { return eval('return static::tm(...);'); } function viaGen() { yield self::tm(...); yield static::ts(...); yield $this->tp(...); }
  function alias1() { return $this->tm2(...); } function alias2() { return self::ts2(...); } function alias3() { return static::tm2(...); }
  function deep() { return (fn() => (fn() => (fn() => self::tm(...))())())(); } function sdeep() { return (static fn() => (fn() => self::tm(...))())(); } function sdeep2() { return (fn() => (static fn() => static::ts(...))())(); }
  function strs() { $c = 'A'; $o = $this; return [($c::ts(...))(), ($o::ts(...))(), ($o::tm(...))(), ($c::tm(...))(), ('A::ts'(...))(), ([$o, 'tm'](...))(), (['A', 'ts'](...))(), ([$o, 'tp'](...))()]; }
  static function sstrs() { $c = 'A'; return [($c::ts(...))(), ('A::ts'(...))(), (['A', 'ts'](...))()]; } static function cmp($a, $b) { return $a <=> $b; } static function srt() { $x = [3, 1]; usort($x, static::cmp(...)); return $x; } static function sbad() { $c = 'A'; return ($c::tm(...))(); } static function sbad2() { return (['A', 'tm'](...))(); }
  static function sbad3() { return ('A::tm'(...))(); } static function sbad4() { return Closure::fromCallable('A::tm')(); } static function sbad5() { return Closure::fromCallable(['A', 'tp'])(); }
}
class B extends A { function up() { return Closure::fromCallable('parent::tm'); } function up2() { return A::tm(...); } function up3() { return Closure::fromCallable([$this, 'parent::tp']); } function up4() { return [$this, 'parent::tm'](...); } }
enum E: string { case X = 'x'; function im() { return 'im:' . $this->value; } static function sm() { return 'sm'; } function k1() { return self::im(...); } function k2() { return static::sm(...); } function k3() { return $this->im(...); } static function k4() { return self::im(...); } static function k5() { return E::from(...); } static function k6() { return self::cases(...); } const F = self::sm(...); }
abstract class Ab { abstract function am(); abstract static function asm(); static function mk() { return static::asm(...); } function mk2() { return $this->am(...); } static function mk3() { return self::asm(...); } }
class Co extends Ab { function am() { return 'am'; } static function asm() { return 'asm'; } }
interface If2 { static function ifs(); } class Ic implements If2 { static function ifs() { return 'ifs'; } }
final readonly class Ro { function __construct(public int $v = 1) {} function m() { return $this->v; } function mk() { return $this->m(...); } static function smk() { return self::m(...); } }
$a = new A; $b = new B; $i = 0;
foreach ([fn() => $a->mk1()(), fn() => $a->mk2()(), fn() => $a->mk3()(), fn() => $a->mk4()(), fn() => A::mk5()(), fn() => A::mk6()(), fn() => $b->mk1()(), fn() => $b->mk2()(), fn() => $b->mk3()(), fn() => $b->mk4()(), fn() => B::mk5()(), fn() => B::mk6()(),
  fn() => ($a->hk)(), fn() => ($b->hk)(), fn() => ($a->tm)(), fn() => ($a->tp)(), fn() => ($a->nope)(), fn() => (string)$b, fn() => $b->viaInc()(), fn() => array_map(fn($f) => $f(), iterator_to_array($b->viaGen())),
  fn() => $a->alias1()(), fn() => $a->alias2()(), fn() => $b->alias3()(), fn() => $b->deep()(), fn() => $b->sdeep()(), fn() => $b->sdeep2()(), fn() => $b->strs(), fn() => B::sstrs(), fn() => A::sbad(), fn() => A::sbad2(), fn() => A::sbad3(), fn() => A::sbad4(), fn() => A::sbad5(),
  fn() => $b->up()(), fn() => $b->up2()(), fn() => $b->up3()(), fn() => $b->up4()(), fn() => E::X->k1()(), fn() => E::X->k2()(), fn() => E::X->k3()(), fn() => E::k4()(), fn() => E::k5()('x')->name, fn() => count(E::k6()()), fn() => (E::F)(),
  fn() => Co::mk()(), fn() => (new Co)->mk2()(), fn() => Co::mk3()(), fn() => Ab::mk()(), fn() => Ic::ifs(...)(), fn() => If2::ifs(...)(), fn() => (new Ro(4))->mk()(), fn() => Ro::smk()(),
  fn() => array_map($a->tm(...), [1]), fn() => A::srt(), fn() => cc($b->up()), fn() => cc($b->up2()), fn() => cc($b->mk1()), fn() => cc($b->mk2()), fn() => cc(E::X->k1()), fn() => cc($b->alias3()),
  fn() => $a->tm2(...)->bindTo($b)(), fn() => $b->mk1()->bindTo($a)(), fn() => $b->mk1()->bindTo(null)(), fn() => $b->mk2()->bindTo($a)(), fn() => $b->mk2()->bindTo(null, A::class)(), fn() => $b->mk3()->call($a), fn() => $b->up()->call(new B),
  ] as $f) { t(++$i, $f); }
