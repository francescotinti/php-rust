<?php
set_error_handler(function ($n, $s) { echo "[E$n:$s]"; return true; });
function cc($f) { if (!$f instanceof Closure) return json_encode($f); $r = new ReflectionFunction($f); return ($r->getClosureCalledClass()?->name ?? 'null') . '/' . ($r->getClosureScopeClass()?->name ?? 'null') . '/' . ($r->getClosureThis() ? get_class($r->getClosureThis()) : 'null') . '/' . json_encode($r->isStatic()); }
function t($l, $f) { echo "#$l "; try { echo json_encode($f()), "\n"; } catch (\Throwable $e) { echo get_class($e), ': ', $e->getMessage(), "\n"; } }

function pf() { return get_class(); }
function pcc() { return get_called_class(); }
function ppc() { return get_parent_class(); }
$top = function () { return get_class(); };
$tops = static fn() => get_class();
$topa = fn() => get_class();
class P { }
class K extends P {
  static function s($f) { return $f(); } function i($f) { return $f(); }
  static function scuf($f) { return call_user_func($f); } function icuf($f) { return call_user_func($f); }
  static function smap($f) { return array_map($f, [1])[0]; } function imap($f) { return array_map(fn($x) => $f(), [1])[0]; }
  static function sfwd($f) { return forward_static_call($f); } function ifwd($f) { return forward_static_call($f); }
  static function scufa($f) { return call_user_func_array($f, []); } function isort($f) { $a = [1, 2]; $r = null; usort($a, function ($x, $y) use ($f, &$r) { $r = $f(); return 0; }); return $r; }
  static function sstr() { return 'pf'(); } function istr() { $n = 'pf'; return $n(); } static function sdirect() { return pf(); } function idirect() { return pf(); }
  static function sfcc() { return pf(...)(); } function ifcc() { return pf(...)(); } function ifc2() { return Closure::fromCallable('pf')(); }
  static function sgen($f) { foreach ((function () use ($f) { yield $f(); })() as $v) return $v; } function igen($f) { foreach ((function () use ($f) { yield $f(); })() as $v) return $v; }
  function __toString() { return (string) json_encode(pf2()); } function __get($n) { return $GLOBALS['top'](); } function __call($n, $a) { return $a[0](); } static function __callStatic($n, $a) { return $a[0](); }
  function __destruct() { global $dres; try { $dres = pf(); } catch (\Throwable $e) { $dres = get_class($e); } }
}
function pf2() { try { return get_class(); } catch (\Throwable $e) { return 'E:' . $e->getMessage(); } }
$i = 0;
foreach (['pf' => 'pf', 'pcc' => 'pcc', 'ppc' => 'ppc', 'top' => $top, 'tops' => $tops, 'topa' => $topa, 'gc' => 'get_class', 'gcc' => 'get_called_class', 'gpc' => 'get_parent_class', 'fcc' => get_class(...), 'fccpf' => pf(...)] as $fn => $f) {
  foreach (['s', 'scuf', 'smap', 'scufa', 'sgen'] as $m) t(++$i . "[K::$m($fn)]", fn() => K::$m($f));
  foreach (['i', 'icuf', 'imap', 'isort', 'igen', 'magic'] as $m) t(++$i . "[k->$m($fn)]", fn() => (new K)->$m($f));
  t(++$i . "[K::magic($fn)]", fn() => K::zz($f));
  t(++$i . "[plain $fn]", fn() => $f());
  t(++$i . "[bound-call $fn]", fn() => Closure::bind(fn() => $f(), new K, K::class)());
  t(++$i . "[dummy-call $fn]", fn() => Closure::bind(fn() => $f(), new K)());
  t(++$i . "[dummy-cuf $fn]", fn() => Closure::bind(fn() => call_user_func($f), new K)());
  t(++$i . "[dummy-map $fn]", fn() => Closure::bind(fn() => array_map($f, [])  === [] ? array_map(fn($q) => $f(), [1]) : 0, new K)());
}
foreach (['sstr', 'sdirect', 'sfcc'] as $m) t(++$i . "[K::$m]", fn() => K::$m());
foreach (['istr', 'idirect', 'ifcc', 'ifc2'] as $m) t(++$i . "[k->$m]", fn() => (new K)->$m());
t(++$i . '[toString]', fn() => (string) new K);
t(++$i . '[__get]', fn() => (new K)->zz);
t(++$i . '[destruct]', function () { global $dres; $k = new K; unset($k); return $dres; });
spl_autoload_register(function ($c) { echo '(al:', pf2(), ')'; });
t(++$i . '[autoload from static]', fn() => Closure::bind(fn() => class_exists('Zzz1'), new K)());
t(++$i . '[autoload from method]', fn() => Closure::bind(fn() => class_exists('Zzz2'), new K, K::class)());
set_error_handler(function ($n, $s) { echo "[E$n:$s|", pf2(), ']'; return true; });
t(++$i . '[handler in dummy]', fn() => Closure::bind(function () { return $undef1 ?? trigger_error('x') ; }, new K)());
t(++$i . '[handler in K]', fn() => Closure::bind(function () { return trigger_error('y'); }, new K, K::class)());
