<?php declare(strict_types=1);
function t($l, $f) { echo "#$l "; try { $r = $f(); echo is_object($r) ? get_class($r) : var_export($r, true), "\n"; } catch (\Throwable $e) { echo get_class($e), ': ', $e->getMessage(), "\n"; } }
set_error_handler(function($n,$s,$f,$l){ echo "[E$n:$s]"; return true; });
class V { public float|string $fs = 1.5; public ?float $nf = null; public int|float $if = 0; public float $f = 0.0; public self|float $sf = 0.0; public readonly float|string $ro; static float|string $sfs = 'a'; public string $s = '';
  function __construct(public float|null $p = 1, float|string $ro = 2) { $this->ro = $ro; } function set($n, $v) { $this->$n = $v; return $this->$n; } }
function pf(float|string $a) { return $a; } function pfn(?float $a = 3) { return $a; } function pfd(float|bool $a = 7) { return $a; } function rf(int $v): float|string { return $v; } function pr(float|string &$a) { return $a; }
#[\Deprecated("use other", since: "1.2")] function old($a = 1) { return "old$a"; }
class DP { #[\Deprecated] function m() { return 'm'; } #[\Deprecated("static one")] static function s() { return 's'; } #[Deprecated] function ok() { return 'ok'; } function gen() { yield old(2); } }
#[Attribute] class Marker {} #[Marker] function marked($a, $b = 2) { return $a + $b; }
class Sl { public $a = 1; public $b; public $c; function __construct() { $this->b = [1]; $this->c = &$this->b; } function __sleep() { return ['a', 'b', 'c']; } }
class Sz { public $x; public $y; function __serialize(): array { $s = ['k']; return ['x' => &$s, 'y' => &$s]; } function __unserialize(array $d): void { $this->x = &$d['x']; $this->y = &$d['y']; } }
t(1, fn() => pf(5));
t(2, fn() => pf(5.5));
t(3, fn() => pf('s'));
t(4, fn() => pf(true));
t(5, fn() => pfn());
t(6, fn() => pfn(4));
t(7, fn() => pfd());
t(8, fn() => pfd(1));
t(9, fn() => rf(3));
t(10, function () { $v = 3; return pr($v); });
t(11, fn() => (new V)->p);
t(12, fn() => (new V(4))->p);
t(13, fn() => (new V)->ro);
t(14, fn() => (new V)->set('fs', 3));
t(15, fn() => (new V)->set('nf', 3));
t(16, fn() => (new V)->set('if', 3));
t(17, fn() => (new V)->set('f', 3));
t(18, fn() => (new V)->set('sf', 3));
t(19, fn() => (new V)->set('s', 3));
t(20, fn() => (new V)->set('fs', null));
t(21, function () { $o = new V; $o->fs = 7; $o->fs .= 'x'; return $o->fs; });
t(22, function () { $o = new V; $o->f = 2; $o->f++; return $o->f; });
t(23, function () { $o = new V; $r = &$o->fs; $r = 9; return $o->fs; });
t(24, function () { V::$sfs = 4; return V::$sfs; });
t(25, function () { $o = new V; $o->ro = 5; });
t(26, fn() => old());
t(27, fn() => old(a: 5));
t(28, fn() => call_user_func('old', 3));
t(29, fn() => array_map('old', [1, 2]));
t(30, fn() => (new DP)->m());
t(31, fn() => DP::s());
t(32, fn() => (new DP)->ok());
t(33, fn() => iterator_to_array((new DP)->gen()));
t(34, fn() => @old());
t(35, fn() => (old(...))(8));
t(36, fn() => marked(1));
t(37, fn() => marked(b: 1));
t(38, fn() => marked(b: 1, a: 1));
t(39, fn() => count((new ReflectionFunction('old'))->getAttributes()));
t(40, function () { $u = unserialize(serialize(new Sl)); $u->b[] = 2; return $u->c; });
t(41, fn() => serialize(new Sz));
t(42, function () { $u = unserialize(serialize(new Sz)); $u->x[] = 'm'; return $u->y; });
