<?php declare(strict_types=1);
$GLOBALS['n']=0;
function t($f){ $n=++$GLOBALS['n']; echo "#$n "; try{ echo json_encode($f()),"\n"; }catch(\Throwable $e){ echo get_class($e),': ',$e->getMessage(),"\n"; } }
class V { public float|string $fs = 0.0; public ?float $nf = null; public int|float $if = 0; public self|float|null $sf = null; public readonly float|bool $ro; public float $f = 0.0; public static float|string $st = 1.5;
  function __construct(public float|string|null $p = 5, float|bool $ro = 1.0){ $this->ro = $ro; } function __sleep(){ return ['fs', 'if', 'p']; } }
class Hooked { public float|string $h { set(float|string $v) { $this->h = $v; } } public array $log = []; function __set($n, $v){ $this->log[] = $n; } }
#[\Deprecated('use g2')] function old(int $a = 1){ return $a; }
#[Attr] function other(int $a = 1){ return $a + 1; }
class Dm { #[\Deprecated] static function s(){ return 's'; } #[\Deprecated('m', since: '2.0')] function m(){ return 'm'; } #[\Deprecated] function g(){ yield 1; } }
function u(float|string $a, float|int|null $b = null, A1|float ...$r){ return [$a, $b, $r]; }
class A1 {}
t(function () { $v = new V; $v->fs = 5; return var_export($v->fs, true); });
t(function () { $v = new V; $v->nf = 5; $v->f = 7; return [var_export($v->nf, true), var_export($v->f, true)]; });
t(function () { $v = new V; $v->if = 5; return var_export($v->if, true); });
t(function () { $v = new V; $v->sf = 5; return var_export($v->sf, true); });
t(function () { $v = new V(3, 1); return [var_export($v->p, true), var_export($v->ro, true)]; });
t(function () { $v = new V; return var_export($v->p, true); });
t(function () { $v = new V; $v->fs += 2; $v->fs++; return var_export($v->fs, true); });
t(function () { $v = new V; $r = &$v->fs; $r = 5; return var_export($v->fs, true); });
t(function () { $v = new V; $n = 'fs'; $v->$n = 9; return var_export($v->$n, true); });
t(function () { V::$st = 4; return var_export(V::$st, true); });
t(function () { $v = new V; $v->f = '1.5'; return $v->f; });
t(function () { $v = new V; $v->fs = true; return $v->fs; });
t(function () { $v = new V; $v->ro = 2; return 1; });
t(function () { $h = new Hooked; $h->h = 5; return var_export($h->h, true); });
t(function () { $h = new Hooked; $h->zz = 5; return $h->log; });
t(fn() => array_map(fn($x) => var_export($x, true), u(5, 6, 7, new A1)));
t(fn() => u(a: 5, b: 6)[0] === 5.0);
t(fn() => u(true));
t(fn() => call_user_func_array('u', ['b' => 1, 'a' => 2])[1] === 1);
t(fn() => array_map('u', [1])[0][0] === 1.0);
t(function () { $v = new V; $v->fs = 5; $v->if = 3; $s = serialize($v); return [$s, var_export(unserialize($s)->fs, true)]; });
t(function () { $a = [1]; $o = new class($a) { public $x; public $y; function __construct(&$a){ $this->x = &$a; $this->y = &$a; } function __serialize(): array { return ['x' => &$this->x, 'y' => &$this->y]; } function __unserialize(array $d): void { $this->x = &$d['x']; $this->y = &$d['y']; } }; $u = unserialize(serialize($o)); $u->x[] = 2; return [serialize($o), count($u->y)]; });
set_error_handler(function ($n, $s) { echo "[E$n:$s]"; return true; });
t(fn() => old());
t(fn() => old('x'));
t(fn() => other());
t(fn() => Dm::s());
t(fn() => (new Dm)->m());
t(fn() => iterator_to_array((new Dm)->g()));
t(fn() => array_map('old', [1, 2]));
t(fn() => call_user_func('Dm::s'));
t(fn() => old(...)(3));
t(fn() => (new ReflectionFunction('old'))->invoke(4));
t(fn() => count((new ReflectionFunction('old'))->getAttributes()));
t(fn() => @old(5));
t(function () { set_error_handler(function ($n, $s) { throw new Exception("thrown:$s"); }); try { return old(); } finally { restore_error_handler(); } });
t(fn() => old(a: 2));
