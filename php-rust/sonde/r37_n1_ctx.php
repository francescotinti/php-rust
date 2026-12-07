<?php
$GLOBALS['n']=0;
function t($f){ $n=++$GLOBALS['n']; echo "#$n "; try{ echo json_encode($f()),"\n"; }catch(\Throwable $e){ echo get_class($e),': ',$e->getMessage(),"\n"; } }
class A { function m(){ return 1; } }
function w(){ return "5 apples" + 1; }
function ub(){ return (new A)->m(...)->bindTo(null) === null; }
function sb(){ return (static function () {})->bindTo(new A) === null; }
class D { public $b; function __construct($b){ $this->b = $b; } function __destruct(){ try { $r = ($this->b)(); echo "[d:", json_encode($r), "]"; } catch (ErrorException $e) { echo "[d-caught]"; } } }
class S { public $b; function __construct($b){ $this->b = $b; } function __toString(){ try { return json_encode(($this->b)()); } catch (ErrorException $e) { return 'ts-caught'; } } }
function gen($b){ $x = w(); try { yield $b(); } catch (ErrorException $e) { yield 'g-caught'; } }
function gen2($b){ try { yield $b(); } catch (ErrorException $e) { yield 'g-caught'; } }
foreach (['throw', 'log'] as $mode) {
  $log = [];
  if ($mode === 'throw') set_error_handler(function ($n, $s) { throw new ErrorException(substr($s, 0, 16)); });
  else set_error_handler(function ($n, $s) use (&$log) { $log[] = substr($s, 0, 8); return true; });
  foreach (['ub', 'sb'] as $b) {
    t(function () use ($b, &$log) { $log = []; $x = w(); $d = new D($b); unset($d); return $log; });
    t(function () use ($b, &$log) { $log = []; $x = w(); $s = (string) new S($b); return [$s, $log]; });
    t(function () use ($b, &$log) { $log = []; $r = []; foreach (gen($b) as $v) $r[] = $v; return [$r, $log]; });
    t(function () use ($b, &$log) { $log = []; $x = w(); $r = []; foreach (gen2($b) as $v) $r[] = $v; return [$r, $log]; });
    t(function () use ($b, &$log) { $log = []; $x = w(); $r = array_map(function ($i) use ($b) { try { return $b(); } catch (ErrorException $e) { return 'cb-caught'; } }, [1, 2]); return [$r, $log]; });
    t(function () use ($b, &$log) { $log = []; $x = w(); $r = eval('try { return ' . $b . '(); } catch (ErrorException $e) { return "ev-caught"; }'); return [$r, $log]; });
    t(function () use ($b, &$log) { $log = []; $x = w(); $a = [3, 1, 2]; usort($a, function ($p, $q) use ($b) { try { $b(); } catch (ErrorException $e) { echo "[u]"; } return $p <=> $q; }); return [$a, $log]; });
    t(function () use ($b, &$log) { $log = []; $x = w(); $r = call_user_func(function () use ($b) { try { return $b(); } catch (ErrorException $e) { return 'cuf-caught'; } finally { echo "[f]"; } }); return [$r, $log]; });
    t(function () use ($b, &$log) { $log = []; $x = w(); ob_start(); try { $r = $b(); } catch (ErrorException $e) { $r = 'ob-caught'; } $s = ob_get_clean(); return [$r, $s, $log]; });
  }
  restore_error_handler();
}
