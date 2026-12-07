<?php
function t($l, $f) { echo "#$l "; try { echo json_encode($f()), "\n"; } catch (\Throwable $e) { echo get_class($e), ': ', substr($e->getMessage(), 0, 60), ' @', $e->getLine(), "\n"; } }

function g1() { try { $v = yield "5 x" + 1; echo "[r1]"; yield 'second'; } catch (ErrorException $e) { echo "[g1 caught]"; yield 'GC'; } }
function g2() { try { $a = []; $v = yield $a['nk']; echo "[r2]"; yield 'second'; } catch (ErrorException $e) { echo "[g2 caught]"; yield 'GC'; } }
function g3() { $v = yield "5 x" + 1; echo "[r3]"; try { yield 'second'; } finally { } }
function g4() { try { foreach ([1, 2] as $i) { $v = yield "$i x" + 1; echo "[r4]"; } } catch (ErrorException $e) { echo "[g4 caught]"; yield 'GC'; } }
function g5() { try { $v = yield $u; echo "[r5]"; yield 'second'; } catch (ErrorException $e) { echo "[g5 caught]"; yield 'GC'; } }
function g6() { try { yield 1 => "5 x" + 1; echo "[r6]"; } finally { echo "[g6 fin]"; } }
set_error_handler(function($n,$s,$f,$l){ echo "[", substr($s,0,30), " L$l ", basename($f), " bt=", implode('<', array_map(fn($x) => $x['function'], array_slice(debug_backtrace(), 1, 4))), "]"; return true; });

t(1, function() { $g = g1(); $r = [$g->current()]; $r[] = $g->send('s'); return $r; });
t(2, function() { $r = []; foreach (g1() as $v) { $r[] = $v; } return $r; });
t(3, function() { $g = g2(); $r = [$g->current()]; $g->next(); $r[] = $g->current(); return $r; });
t(4, function() { $g = g3(); $r = [$g->current()]; $r[] = $g->send('s'); return $r; });
t(5, function() { return iterator_to_array(g4(), false); });
t(6, function() { $g = g5(); $r = [$g->current()]; $r[] = $g->send('s'); return $r; });
t(7, function() { return iterator_to_array(g6(), false); });
t(8, function() { $g = g1(); $r = [$g->current()]; try { $r[] = $g->send('s'); } catch (ErrorException $e) { $r[] = 'outer caught'; } return $r; });
t(9, function() { $f = function() { yield from g1(); }; $r = []; foreach ($f() as $v) { $r[] = $v; } return $r; });
t(10, function() { $g = g4(); $r = []; while ($g->valid()) { $r[] = $g->current(); $g->send('x'); } return $r; });
