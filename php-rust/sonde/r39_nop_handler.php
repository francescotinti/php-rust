<?php
function t($l, $f) { echo "#$l "; try { echo json_encode($f()), "\n"; } catch (\Throwable $e) { echo get_class($e), ': ', substr($e->getMessage(), 0, 60), ' @', $e->getLine(), ' in ', ($e->getTrace()[0]['function'] ?? '-'), "\n"; } }
function w() { return "5 apples" + 1; }
function un() { $a = []; return $a['nokey']; }
set_error_handler(function($n,$s,$f,$l){ echo "[H $s L$l f=", basename($f), " fn=", (debug_backtrace()[1]['function'] ?? '-'), "]"; return true; });

function e1() { $x = w(); try { } catch (Exception $e) { } return 1; }
function e2() { $x = w(); try { try { $y = 1; } finally { } } catch (Exception $e) { } return 1; }
function e3() { $x = w(); try { try { } finally { } } catch (Exception $e) { } return 1; }
function e4() { $x = w();
  try { $y = 2; } catch (Exception $e) { }
  try { $y = 3; } catch (Exception $e) { } return 1; }
function e5() { $x = w(); try { } finally { } return $u; }
function g1() { $x = w(); try { yield 1; } catch (Exception $e) { } }
function g2() { try { $x = w(); yield 1; yield 2; } catch (Exception $e) { } }
function g3() { $x = w(); yield 1; $y = un(); yield 2; try { yield 3; } finally { } }
function g4() { try { } finally { } $x = w(); yield; yield; }
function g5() { foreach ([1,2] as $i) { try { $x = w(); yield $i; } catch (ErrorException $e) { yield 'caught'; } } }
function g6() { try { yield yield w(); } catch (ErrorException $e) { yield 'caught'; } }
function g7() { $x = w(); try { try { yield 1; } finally { } } catch (ErrorException $e) { yield 'c'; } }
function l1() { foreach ([1,2] as $i) { try { $x = w(); } catch (ErrorException $e) { return 'c'; } } return 1; }
function l2() { for ($i = 0; $i < 2; $i++) { $x = w(); try { } catch (ErrorException $e) { return 'c'; } } return 1; }
function l3() { $i = 0; a: $x = w(); try { $i++; } catch (ErrorException $e) { return 'c'; } if ($i < 2) goto a; return 1; }
function l4() { $x = un(); try { try { try { $z = w(); } finally { } } finally { } } catch (ErrorException $e) { return 'c'; } return 1; }
function s1($v) { switch ($v) { case 1: $x = w(); try { } catch (Exception $e) { } break; } return 1; }
function f1() { try { $x = w(); } finally { try { } finally { } } return 1; }
function f2() { try { $x = w(); return 5; } finally { try { $y = un(); } catch (ErrorException $e) { return 'c2'; } } }
function c1() { try { throw new Exception('q'); } catch (Exception $e) { $x = w(); try { } finally { } } return 1; }
function c2() { try { throw new Exception('q'); } catch (Exception $e) { $x = w(); } try { } finally { } return 1; }
t(1, fn() => e1()); t(2, fn() => e2()); t(3, fn() => e3()); t(4, fn() => e4()); t(5, fn() => e5());
t(6, fn() => iterator_to_array(g1(), false)); t(7, fn() => iterator_to_array(g2(), false)); t(8, fn() => iterator_to_array(g3(), false));
t(9, fn() => iterator_to_array(g4(), false)); t(10, fn() => iterator_to_array(g5(), false)); t(11, fn() => iterator_to_array(g6(), false));
t(12, fn() => iterator_to_array(g7(), false));
t(13, fn() => l1()); t(14, fn() => l2()); t(15, fn() => l3()); t(16, fn() => l4()); t(17, fn() => s1(1));
t(18, fn() => f1()); t(19, fn() => f2()); t(20, fn() => c1()); t(21, fn() => c2());
t(22, function() { $r = []; foreach (g2() as $v) { $r[] = $v; } return $r; });
t(23, function() { $r = []; foreach (g5() as $v) { $r[] = $v; } return $r; });
t(24, function() { $g = g6(); $r = [$g->current()]; $r[] = $g->send('a'); $r[] = $g->send('b'); return $r; });
t(25, function() { $g = g3(); $r = []; while ($g->valid()) { $r[] = $g->current(); $g->next(); } return $r; });
t(26, function() { function yf() { yield from g2(); try { yield from g1(); } finally { } } return iterator_to_array(yf(), false); });
t(27, function() { $f = function() { $x = w(); try { } finally { } return 1; }; return $f(); });
t(28, function() { $f = fn() => e1() + e5(); return $f(); });
t(29, function() { return array_map(fn($i) => e1() + $i, [1, 2]); });
t(30, function() { return e1() + l1() + c2(); });
