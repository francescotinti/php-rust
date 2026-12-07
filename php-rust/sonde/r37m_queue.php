<?php
function t($l, $f) { echo "$l: "; try { echo json_encode($f()), "\n"; } catch (\Throwable $e) { echo get_class($e), ': ', substr($e->getMessage(), 0, 40), "\n"; } }
class A { function m() { return 1; } public $p; function __toString() { return 'A' . ("3 x" + 1); } }
function w() { return "5 apples" + 1; }
function u() { $a = []; return $a['nokey']; }
function d() { $o = new A; return (string) $o; }
$refuse = fn() => (new A)->m(...)->bindTo(null);
$shapes = [
  'one' => function () { $x = w(); return 'r'; },
  'two' => function () { $x = w(); $y = u(); return 'r'; },
  'three' => function () { $x = w(); $y = u(); $z = w(); return 'r'; },
  'two echo between' => function () { $x = w(); echo '|'; $y = u(); return 'r'; },
  'try around second' => function () { $x = w(); try { $y = u(); } catch (ErrorException $e) { return 'caught second'; } return 'r'; },
  'try around both' => function () { try { $x = w(); $y = u(); } catch (ErrorException $e) { return 'caught:' . substr($e->getMessage(), 0, 12); } return 'r'; },
  'try echo' => function () { $x = w(); try { echo '<in>'; } catch (ErrorException $e) { return 'caught in echo try'; } return 'r'; },
  'finally' => function () { $x = w(); try { $y = u(); } finally { echo '[fin]'; } return 'r'; },
  'inline before try' => function () use ($refuse) { $x = "5 apples" + 1; try { $r = $refuse(); } catch (ErrorException $e) { return 'CAUGHT IN BIND TRY'; } return 'r'; },
  'origin try then bind try' => function () use ($refuse) { try { $x = w(); } catch (ErrorException $e) { echo '[origin]'; } try { return $refuse() === null; } catch (ErrorException $e) { return 'bind:' . substr($e->getMessage(), 0, 11); } },
  'inline origin try' => function () use ($refuse) { try { $x = "5 apples" + 1; } catch (ErrorException $e) { echo '[origin]'; } try { return $refuse() === null; } catch (ErrorException $e) { return 'bind'; } },
  'same stmt in try' => function () use ($refuse) { try { $x = [w(), $refuse()]; } catch (ErrorException $e) { return 'c:' . substr($e->getMessage(), 0, 11); } return 'r'; },
  'nested try' => function () use ($refuse) { $x = w(); try { try { $r = $refuse(); } catch (ErrorException $e) { return 'inner'; } } catch (ErrorException $e) { return 'outer'; } return 'r'; },
  'try in loop' => function () use ($refuse) { $n = []; foreach ([1, 2] as $i) { $x = w(); try { $r = $refuse(); $n[] = 'ok'; } catch (ErrorException $e) { $n[] = 'c'; } } return $n; },
  'return in try' => function () { try { $x = w(); return 'ret'; } catch (ErrorException $e) { return 'caught'; } },
  'catch body' => function () use ($refuse) { try { throw new Exception('x'); } catch (Exception $e) { $x = w(); try { $r = $refuse(); } catch (ErrorException $e2) { return 'C'; } } return 'r'; },
  'finally body' => function () use ($refuse) { try { $x = w(); } finally { try { $r = $refuse(); } catch (ErrorException $e2) { return 'F'; } } return 'r'; },
  'refuse after one' => function () use ($refuse) { $x = w(); try { $r = $refuse(); } catch (ErrorException $e) { return 'CAUGHT IN BIND TRY'; } return 'r'; },
  'refuse after two' => function () use ($refuse) { $x = w(); $y = u(); try { $r = $refuse(); } catch (ErrorException $e) { return 'CAUGHT IN BIND TRY'; } return 'r'; },
  'refuse finally' => function () use ($refuse) { $x = w(); try { $r = $refuse(); } finally { echo '[fin]'; } return 'r'; },
  'refuse alone try' => function () use ($refuse) { try { $r = $refuse(); } catch (ErrorException $e) { return 'caught-in-place'; } return 'r'; },
  'refuse then one' => function () use ($refuse) { $r = $refuse(); $x = w(); return $r === null; },
  'refuse twice' => function () use ($refuse) { $r = $refuse(); $q = $refuse(); return [$r, $q]; },
  'tostring' => function () { $x = w(); $s = d(); return $s; },
  'loop' => function () { $n = 0; foreach ([1, 2, 3] as $i) { try { $x = w(); $n++; } catch (ErrorException $e) { $n += 10; } } return $n; },
  'generator' => function () { $g = (function () { $x = w(); yield 1; $y = u(); yield 2; })(); $r = []; foreach ($g as $v) { $r[] = $v; } return $r; },
  'callback' => fn() => array_map(function ($i) { $x = w(); return $i; }, [1, 2]),
  'suppressed mix' => function () { $x = @w(); $y = u(); $z = @u(); return 'r'; },
  'error_get_last' => function () { $x = w(); $y = u(); return error_get_last()['message'] ?? 'none'; },
];
$modes = ['none' => null, 'echo' => function ($n, $s) { echo "[E$n:" . substr($s, 0, 14) . "]"; return true; }, 'quiet' => function ($n, $s) { $GLOBALS['log'][] = $n; return true; },
  'throw' => function ($n, $s) { throw new ErrorException(substr($s, 0, 24), 0, $n); }, 'false' => function ($n, $s) { echo "[h$n]"; return false; },
  ];
foreach ($modes as $mode => $h) {
  if ($h) set_error_handler($h);
  foreach ($shapes as $sn => $f) { $GLOBALS['log'] = []; t("$mode.$sn", $f); if ($mode === 'quiet') echo "  log=", json_encode($GLOBALS['log']), "\n"; }
  if ($h) restore_error_handler();
}
