<?php
$GLOBALS['n']=0;
function t($f){ $n=++$GLOBALS['n']; echo "#$n "; try{ echo json_encode($f()),"\n"; }catch(\Throwable $e){ echo get_class($e),': ',$e->getMessage(),"\n"; } }
class H { public $v = 3; function mk(){ return static fn() => 42; } function mk2(){ return static fn() => fn() => static::class; } function mk3(){ return fn() => static fn() => self::class; } function cb(){ return array_map(static fn($x) => $x * 2, [1, 2]); } function flt(){ return array_filter([1, 2, 3], static fn($x) => $x > 1); } static function sm(){ return static fn() => static::class; } const K = 'k'; function ck(){ return (static fn() => self::K . static::K)(); } function gen(){ return (static function () { yield 1; yield 2; })(); } function byref(){ $f = static fn&(array &$a) => $a; $z = [1]; $r = &$f($z); $r[] = 2; return $z; } function nest(){ return (static fn() => (fn() => (static fn() => 7)())())(); } }
class H2 extends H { const K = 'k2'; }
function rf($c){ $r = new ReflectionFunction($c); return [$r->isStatic(), $r->getClosureThis() === null, $r->getClosureScopeClass()?->name, $r->getClosureCalledClass()?->name]; }
t(fn() => (new H)->mk()());
t(fn() => (new H2)->mk2()()());
t(fn() => (new H2)->mk3()()());
t(fn() => (new H)->cb());
t(fn() => array_values((new H)->flt()));
t(fn() => H2::sm()());
t(fn() => (new H2)->ck());
t(fn() => iterator_to_array((new H)->gen()));
t(fn() => (new H)->byref());
t(fn() => (new H)->nest());
t(fn() => rf((new H2)->mk()));
t(fn() => rf((new H2)->mk2()));
t(fn() => rf((new H2)->mk2()()));
t(fn() => rf((new H2)->mk3()));
t(fn() => rf((new H2)->mk3()()));
t(fn() => rf(H2::sm()));
t(fn() => rf(fn() => 1));
t(fn() => rf(static fn() => 1));
t(fn() => rf((new H2)->cb(...)));
t(fn() => rf(H2::sm(...)));
t(fn() => rf(Closure::bind(fn() => 1, new H2, H::class)));
t(fn() => rf(Closure::bind(fn() => 1, null, H2::class)));
t(fn() => rf(Closure::bind(fn() => 1, new H2)));
t(fn() => rf((new H2)->mk3()->bindTo(new H)));
t(fn() => rf((new H2)->mk3()->bindTo(null)));
t(fn() => @(new H)->mk()->bindTo(new H) === null);
t(fn() => (new H)->mk()->bindTo(null, H2::class)());
t(fn() => @(new H)->mk()->call(new H));
t(fn() => @Closure::bind((new H)->mk(), new H2) === null);
t(fn() => Closure::bind(H::sm(), null, H2::class)());
t(function () { $o = new H; $f = fn() => $this->v; return Closure::bind($f, $o, H::class)(); });
t(function () { $f = static fn() => @get_class(); return [Closure::bind($f, null, H::class)(), 1]; });
t(function () { $f = fn() => get_class(); return $f(); });
t(function () { $c = (new H)->cb(...); return [@$c->bindTo(null) === null, @$c->bindTo(new H2) !== null, @$c->bindTo(new stdClass) === null, @$c->bindTo(new H, 'H2') === null]; });
t(function () { $c = Closure::fromCallable([new H, 'cb']); $d = Closure::fromCallable($c); return [$c === $d, $d()]; });
t(function () { $c = (new H)->cb(...); return [$c == (new H)->cb(...), spl_object_id($c) === spl_object_id($c)]; });
t(function () { $c = strlen(...); return @$c->bindTo(new H) === null; });
