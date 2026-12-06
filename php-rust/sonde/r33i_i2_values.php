<?php
set_error_handler(function ($n, $s) { echo "[E$n:$s]"; return true; });
function cc($f) { $r = new ReflectionFunction($f); return ($r->getClosureCalledClass()?->name ?? 'null') . '/' . ($r->getClosureScopeClass()?->name ?? 'null') . '/' . ($r->getClosureThis() ? get_class($r->getClosureThis()) : 'null') . '/' . json_encode($r->isStatic()); }
function t($l, $f) { echo "#$l "; try { echo json_encode($f()), "\n"; } catch (\Throwable $e) { echo get_class($e), ': ', $e->getMessage(), "\n"; } }

class P { function im($a = 0) { return 'im:' . static::class . ':' . get_class($this) . $a; } static function sm($a = 0) { return 'sm:' . static::class . $a; } function __invoke($a = 0) { return 'inv:' . static::class; } function __call($n, $a) { return "call:$n:" . static::class; } static function __callStatic($n, $a) { return "cs:$n:" . static::class; }
  private function pv() { return 'pv'; } protected static function ps() { return 'ps:' . static::class; }
  function mk($v) { return $v(...); } static function smk($v) { return $v(...); } function mkc($v) { return (fn() => $v(...))(); } function mks($v) { return (static fn() => $v(...))(); } function mkg($v) { foreach ((function () use ($v) { yield $v(...); })() as $f) return $f; } }
class K extends P { function kmk($v) { return $v(...); } } class U { function mk($v) { return $v(...); } function im() { return 'U:im'; } }
$p = new P; $k = new K; $u = new U; $cl = fn() => 'cl'; $i = 0;
$vals = ['P::sm', 'K::sm', 'P::im', 'K::im', ['P', 'sm'], ['K', 'sm'], ['P', 'im'], ['K', 'im'], [$p, 'im'], [$k, 'im'], [$k, 'sm'], [$u, 'im'], $p, $k, $cl, 'P::zz', ['P', 'zz'], [$k, 'zz'], ['P', 'pv'], [$k, 'pv'], 'P::ps', ['K', 'ps'], 'strlen', [$k, 'P::im'], ['K', 'parent::sm'], 'nope', ['P', 'nope2'], 'K::pv'];
$makers = [fn($v) => $p->mk($v), fn($v) => $k->mk($v), fn($v) => P::smk($v), fn($v) => K::smk($v), fn($v) => $k->mkc($v), fn($v) => $k->mks($v), fn($v) => $k->mkg($v), fn($v) => $k->kmk($v), fn($v) => $u->mk($v), fn($v) => $v(...)];
foreach ($vals as $vi => $v) { foreach ($makers as $mi => $mk) { t("{$vi}_{$mi}", function () use ($v, $mk) { $f = $mk($v); $r = cc($f) . '=>'; try { $r .= json_encode($f('x')); } catch (\Throwable $e) { $r .= get_class($e) . ':' . $e->getMessage(); } return $r; }); } }
