<?php
class L { static $log = []; static $mode = 'none'; }
function h($n, $s, $f, $l) { $bt = debug_backtrace(); $tag = $n . ':' . substr($s, 0, 26) . '@' . $l . '/' . ($bt[1]['function'] ?? '-');
  if (L::$mode === 'echo') { echo '[', $tag, ']'; return true; }
  if (L::$mode === 'false') { L::$log[] = $tag; return false; }
  if (L::$mode === 'throw') { throw new ErrorException($s, 0, $n, $f, $l); }
  L::$log[] = $tag; return true; }
function t($l, $f) { L::$log = []; echo "#$l "; try { $r = json_encode($f()); } catch (\Throwable $e) { $r = get_class($e) . ': ' . substr($e->getMessage(), 0, 30) . ' @' . $e->getLine() . ' ' . ($e->getTrace()[0]['function'] ?? '-'); } echo $r, ' | ', implode(';', L::$log), "\n"; }
function w() { return "5 apples" + 1; }
function un() { $a = []; return $a['nokey']; }
function r1() { try { $x = w(); return 5; } catch (ErrorException $e) { return 'c'; } }
function r2() { try { return w(); } catch (ErrorException $e) { return 'c'; } }
function r3() { try { $x = w(); return 5; } finally { try { $y = un(); } catch (ErrorException $e) { return 'c2'; } } }
function r4() { try { return $u; } catch (ErrorException $e) { return 'c'; } finally { $q = 1; } }
function r5() { try { throw new LogicException('x'); } catch (LogicException $e) { $x = w(); return 'in-catch'; } }
function r6() { try { $q = 1; } finally { $x = w(); return 'in-finally'; } }
function r7() { $x = w(); return 7; }
function r8() { try { $q = 1; } catch (Exception $e) { } $x = w(); return 8; }
function r9() { foreach ([1, 2] as $i) { try { $x = w(); if ($i == 1) continue; return $i; } catch (ErrorException $e) { return 'c' . $i; } } return 'end'; }
function r10() { try { try { $x = w(); return 1; } finally { $y = un(); } } catch (ErrorException $e) { return 'outer:' . substr($e->getMessage(), 0, 9); } }
function r11() { try { $x = w(); } catch (ErrorException $e) { return 'c'; } return un(); }
function r12() { try { return [w(), un()]; } catch (ErrorException $e) { return 'c'; } }
function &r13() { static $s = 1; try { $x = w(); return $s; } catch (ErrorException $e) { return $s; } }
function r14() { try { $x = w(); return; } catch (ErrorException $e) { return 'c'; } }
function r15() { $f = function() { try { $x = w(); return 'cl'; } catch (ErrorException $e) { return 'c'; } }; return $f(); }
function r16() { try { $x = w(); return yield 1; } catch (ErrorException $e) { return 'c'; } }

L::$mode = 'none'; restore_error_handler();
t(1, function() { return r1(); });
t(2, function() { return r2(); });
t(3, function() { return r3(); });
t(4, function() { return r4(); });
t(5, function() { return r5(); });
t(6, function() { return r6(); });
t(7, function() { return r7(); });
t(8, function() { return r8(); });
t(9, function() { return r9(); });
t(10, function() { return r10(); });
t(11, function() { return r11(); });
t(12, function() { return r12(); });
t(13, function() { return r13(); });
t(14, function() { return r14(); });
t(15, function() { return r15(); });
t(16, function() { $g = r16(); foreach ($g as $v) { } return $g->getReturn(); });
t(17, function() { return r1() . r7(); });
t(18, function() { $x = r7(); return un(); });
t(19, function() { return [r3(), r10()]; });
t(20, function() { $u2 = $nope . r1(); return $u2; });
L::$mode = 'log'; set_error_handler('h');
t(21, function() { return r1(); });
t(22, function() { return r2(); });
t(23, function() { return r3(); });
t(24, function() { return r4(); });
t(25, function() { return r5(); });
t(26, function() { return r6(); });
t(27, function() { return r7(); });
t(28, function() { return r8(); });
t(29, function() { return r9(); });
t(30, function() { return r10(); });
t(31, function() { return r11(); });
t(32, function() { return r12(); });
t(33, function() { return r13(); });
t(34, function() { return r14(); });
t(35, function() { return r15(); });
t(36, function() { $g = r16(); foreach ($g as $v) { } return $g->getReturn(); });
t(37, function() { return r1() . r7(); });
t(38, function() { $x = r7(); return un(); });
t(39, function() { return [r3(), r10()]; });
t(40, function() { $u2 = $nope . r1(); return $u2; });
L::$mode = 'echo'; set_error_handler('h');
t(41, function() { return r1(); });
t(42, function() { return r2(); });
t(43, function() { return r3(); });
t(44, function() { return r4(); });
t(45, function() { return r5(); });
t(46, function() { return r6(); });
t(47, function() { return r7(); });
t(48, function() { return r8(); });
t(49, function() { return r9(); });
t(50, function() { return r10(); });
t(51, function() { return r11(); });
t(52, function() { return r12(); });
t(53, function() { return r13(); });
t(54, function() { return r14(); });
t(55, function() { return r15(); });
t(56, function() { $g = r16(); foreach ($g as $v) { } return $g->getReturn(); });
t(57, function() { return r1() . r7(); });
t(58, function() { $x = r7(); return un(); });
t(59, function() { return [r3(), r10()]; });
t(60, function() { $u2 = $nope . r1(); return $u2; });
L::$mode = 'false'; set_error_handler('h');
t(61, function() { return r1(); });
t(62, function() { return r2(); });
t(63, function() { return r3(); });
t(64, function() { return r4(); });
t(65, function() { return r5(); });
t(66, function() { return r6(); });
t(67, function() { return r7(); });
t(68, function() { return r8(); });
t(69, function() { return r9(); });
t(70, function() { return r10(); });
t(71, function() { return r11(); });
t(72, function() { return r12(); });
t(73, function() { return r13(); });
t(74, function() { return r14(); });
t(75, function() { return r15(); });
t(76, function() { $g = r16(); foreach ($g as $v) { } return $g->getReturn(); });
t(77, function() { return r1() . r7(); });
t(78, function() { $x = r7(); return un(); });
t(79, function() { return [r3(), r10()]; });
t(80, function() { $u2 = $nope . r1(); return $u2; });
L::$mode = 'throw'; set_error_handler('h');
t(81, function() { return r1(); });
t(82, function() { return r2(); });
t(83, function() { return r3(); });
t(84, function() { return r4(); });
t(85, function() { return r5(); });
t(86, function() { return r6(); });
t(87, function() { return r7(); });
t(88, function() { return r8(); });
t(89, function() { return r9(); });
t(90, function() { return r10(); });
t(91, function() { return r11(); });
t(92, function() { return r12(); });
t(93, function() { return r13(); });
t(94, function() { return r14(); });
t(95, function() { return r15(); });
t(96, function() { $g = r16(); foreach ($g as $v) { } return $g->getReturn(); });
t(97, function() { return r1() . r7(); });
t(98, function() { $x = r7(); return un(); });
t(99, function() { return [r3(), r10()]; });
t(100, function() { $u2 = $nope . r1(); return $u2; });
