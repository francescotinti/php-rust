<?php
$GLOBALS['n']=0;
function t($f){ $n=++$GLOBALS['n']; echo "#$n "; try{ echo json_encode($f()),"\n"; }catch(\Throwable $e){ echo get_class($e),': ',$e->getMessage(),"\n"; } }
class A { function m(){ return 1; } function g(){ return get_class(); } }
#[\Deprecated('old')] function dep(){ return 1; }
function ub(){ return (new A)->m(...)->bindTo(null) === null; }
function ib(){ return (fn() => 1)->bindTo(null, 'ArrayObject') === null; }
$kinds = [
  function () { return $undef; },
  function () { $a = []; return $a['k']; },
  function () { $o = new stdClass; return $o->nope; },
  function () { return 'a' . [1]; },
  function () { return dep(); },
  function () { $a = [1, 2]; return $a[1.5]; },
  function () { return strlen(null); },
  function () { return (new A)->g(); },
  function () { $s = 'abc'; return (int) "1e3" + intdiv(7, 2) + ("3 x" * 2); },
  function () { $n = null; return $n[0]; },
];
set_error_handler(function ($n, $s) { throw new ErrorException("E$n:" . substr($s, 0, 18)); });
foreach ($kinds as $k) foreach (['ub', 'ib'] as $b) {
  t(function () use ($k, $b) { $x = $k(); try { return $b(); } catch (ErrorException $e) { return 'in-try:' . $e->getMessage(); } });
}
restore_error_handler();
$log = [];
set_error_handler(function ($n, $s) use (&$log) { $log[] = "E$n:" . substr($s, 0, 12); return true; });
foreach ($kinds as $k) foreach (['ub', 'ib'] as $b) {
  t(function () use ($k, $b, &$log) { $log = []; $x = $k(); $r = $b(); return [$r, $log]; });
}
