<?php
$GLOBALS['n']=0;
function t($f){ $n=++$GLOBALS['n']; echo "#$n "; try{ echo json_encode($f()),"\n"; }catch(\Throwable $e){ echo get_class($e),': ',$e->getMessage(),"\n"; } }
class A { function m(){ return 1; } }
class B extends A {}
function w(){ return "5 apples" + 1; }
$binds = [
  fn() => (new A)->m(...)->bindTo(null),
  fn() => (fn() => 1)->bindTo(null, 'ArrayObject'),
  fn() => (static fn() => 1)->bindTo(new A),
  fn() => (static function () { return 1; })->bindTo(new A),
  fn() => (new A)->m(...)->bindTo(new B, 'B'),
  fn() => (new A)->m(...)->call(new stdClass),
  fn() => (fn() => 1)->bindTo(new A),
];
set_error_handler(function ($n, $s) { throw new ErrorException(substr($s, 0, 24), 0, $n); });
foreach ($binds as $b) {
  t(function () use ($b) { $x = w(); try { $r = $b() === null; } catch (ErrorException $e) { echo "[in-try]"; $r = 'c'; } return $r; });
  t(function () use ($b) { $x = w(); try { $r = $b() === null; } finally { echo "[fin]"; } return $r; });
  t(function () use ($b) { $a = []; $x = $a['k']; try { $r = $b() === null; } catch (Throwable $e) { return 'caught:' . $e->getMessage(); } return $r; });
  t(function () use ($b) { $k = 0; $x = w(); try { $k = 1; $r = $b() === null; $k = 2; } catch (ErrorException $e) { $k += 10; } return $k; });
  t(function () use ($b) { try { $x = w(); } catch (ErrorException $e) { echo "[origin]"; } try { return $b() === null; } catch (ErrorException $e) { return 'bind:' . $e->getMessage(); } });
}
