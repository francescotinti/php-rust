<?php
$GLOBALS['n']=0;
function t($f){ $n=++$GLOBALS['n']; echo "#$n "; try{ echo json_encode($f()),"\n"; }catch(\Throwable $e){ echo get_class($e),': ',$e->getMessage(),"\n"; } }
class A { function m(){ return 1; } }
function w(){ return "5 apples" + 1; }
function ub(){ return (new A)->m(...)->bindTo(null) === null; }
function sb(){ return (static function () {})->bindTo(new A) === null; }
function ok(){ return (function () {})->bindTo(new A) === null; }
function el(){ $e = error_get_last(); return $e === null ? null : substr($e['message'], 0, 14); }
foreach (['ub', 'sb', 'ok'] as $b) {
  t(function () use ($b) { error_clear_last(); $x = @w(); $r = $b(); return [$r, el()]; });
  t(function () use ($b) { error_clear_last(); $r = @$b(); return [$r, el()]; });
  t(function () use ($b) { error_clear_last(); $r = @$b(); $x = @w(); return [$r, el()]; });
  t(function () use ($b) { error_clear_last(); $x = @w(); $r = @$b(); $y = @$b(); return [$r, $y, el()]; });
  t(function () use ($b) { $o = error_reporting(0); error_clear_last(); $x = w(); $r = $b(); $e = el(); error_reporting($o); return [$r, $e]; });
  t(function () use ($b) { $o = error_reporting(E_ALL & ~E_WARNING); $x = w(); $r = $b(); error_reporting($o); return $r; });
  t(function () use ($b) { ob_start(); $x = @w(); $r = @$b(); echo "in"; $s = ob_get_clean(); return [$r, $s]; });
  t(function () use ($b) { ob_start(function ($buf) { return strtoupper($buf); }); echo "x"; $r = @$b(); echo "y"; ob_end_flush(); return $r; });
  t(function () use ($b) { $r = @[@w(), @$b(), @w()]; return $r; });
  t(function () use ($b) { $r = @(w() + (int) $b()); return $r; });
  t(function () use ($b) { $f = fn() => @$b(); return [$f(), $f()]; });
}
