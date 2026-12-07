<?php
$GLOBALS['n']=0;
function t($f){ $n=++$GLOBALS['n']; echo "#$n "; try{ echo json_encode($f()),"\n"; }catch(\Throwable $e){ echo get_class($e),': ',$e->getMessage(),"\n"; } }
class A { function m(){ return 1; } }
function w(){ return "5 apples" + 1; }
$binds = [
  fn() => (new A)->m(...)->bindTo(null),
  fn() => (fn() => 1)->bindTo(null, 'ArrayObject'),
  fn() => (static function () { return 1; })->bindTo(new A),
  fn() => (new A)->m(...)->call(new stdClass),
  fn() => (fn() => 1)->bindTo(new A),
];
$log = [];
$h = function ($n, $s) use (&$log) { $log[] = substr($s, 0, 10); return true; };
foreach ($binds as $b) {
  t(function () use ($b, $h, &$log) { $log = []; set_error_handler($h); $x = w(); $r = $b() === null; $k = count($log); restore_error_handler(); return [$r, $k, $log]; });
  t(function () use ($b, $h, &$log) { $log = []; set_error_handler($h); $x = w(); $r = $b() === null; restore_error_handler(); $k = count($log); return [$r, $k]; });
  t(function () use ($b, $h, &$log) { $log = []; set_error_handler($h, E_WARNING); $x = w(); $r = $b() === null; set_error_handler(null); restore_error_handler(); restore_error_handler(); return [$r, $log]; });
  t(function () use ($b, $h, &$log) { $log = []; set_error_handler($h, E_DEPRECATED); $x = w(); $r = $b() === null; restore_error_handler(); return [$r, $log]; });
  t(function () use ($b, $h, &$log) { $log = []; set_error_handler($h); $x = w(); $r = @$b() === null; $y = w(); restore_error_handler(); return [$r, $log]; });
  t(function () use ($b, $h, &$log) { $log = []; set_error_handler($h); $x = w(); $o = error_reporting(0); $r = $b() === null; error_reporting($o); restore_error_handler(); return [$r, $log]; });
  t(function () use ($b, &$log) { $log = []; set_error_handler(function ($n, $s) use (&$log) { $log[] = substr($s, 0, 6); restore_error_handler(); return true; }); $x = w(); $r = $b() === null; $e = error_get_last(); return [$r, $log, $e === null]; });
}
