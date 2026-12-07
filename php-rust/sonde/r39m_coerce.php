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
function fe(int $x) { echo "[fe]"; try { return $x + 1; } catch (Throwable $e) { return 'C'; } }
function fq(int $x) { try { return $x + 1; } catch (Throwable $e) { return 'C'; } }
function f2(int $x, int $y) { try { return $x + $y; } finally { } }
function fd(int $x = 1, ?int $y = null) { try { return $x; } finally { } }
function fn0(int $x) { return $x; }
function fr(int &$x) { try { return $x; } finally { } }
function fv(int ...$xs) { try { return $xs; } finally { } }
function fg(int $x) { try { yield $x; } finally { } }
function fnest(int $x) { return fq($x + 0.5) + 1; }
function fl(
  int $x
) {
  try { return $x; }
  finally { }
}
class T { function m(int $x) { try { return $x; } catch (Throwable $e) { return 'MC'; } } static function s(int $x) { try { return $x; } finally { } } function __construct(int $x = 0) { try { $this->y = $x; } finally { } } public $y; function __invoke(int $x) { try { return $x; } finally { } } function __call($n, $a) { try { return fq(...$a); } finally { } } }
$GLOBALS['cl'] = function(int $x) { try { return $x; } finally { } };

L::$mode = 'none'; restore_error_handler();
t(1, function() { return fe(1.5); });
t(2, function() { return fq(1.5); });
t(3, function() { return f2(1.5, 2.5); });
t(4, function() { return fd(1.5); });
t(5, function() { return fd(y: 2.5); });
t(6, function() { return fn0(1.5); });
t(7, function() { $a = 1.5; return fr($a); });
t(8, function() { return fv(1.5, 2.5); });
t(9, function() { return iterator_to_array(fg(1.5)); });
t(10, function() { return fnest(1); });
t(11, function() { return fl(1.5); });
t(12, function() { return (new T)->m(1.5); });
t(13, function() { return T::s(1.5); });
t(14, function() { return (new T(1.5))->y; });
t(15, function() { return (new T)(1.5); });
t(16, function() { return (new T)->zz(1.5); });
t(17, function() { return $GLOBALS["cl"](1.5); });
t(18, function() { return call_user_func("fq", 1.5); });
t(19, function() { return array_map("fq", [1.5, 2.5]); });
t(20, function() { return $u . fq(1.5); });
t(21, function() { return w() . fq(1.5); });
t(22, function() { return fq(1.5) . $u; });
t(23, function() { return fq(fq(1.5) + 0.5); });
t(24, function() { return fq(1.5) + fn0(2.5); });
t(25, function() { $x = fq(1.5); $y = un(); return $x; });
t(26, function() { try { return fq(1.5); } catch (ErrorException $e) { return "c:" . $e->getLine(); } });
t(27, function() { return fq("7"); });
t(28, function() { return fq(un() ?? 1.5); });
t(29, function() { return fe($u ?? 1.5) . fe(2.5); });
t(30, function() { return (new ReflectionFunction("fq"))->invoke(1.5); });
L::$mode = 'log'; set_error_handler('h');
t(31, function() { return fe(1.5); });
t(32, function() { return fq(1.5); });
t(33, function() { return f2(1.5, 2.5); });
t(34, function() { return fd(1.5); });
t(35, function() { return fd(y: 2.5); });
t(36, function() { return fn0(1.5); });
t(37, function() { $a = 1.5; return fr($a); });
t(38, function() { return fv(1.5, 2.5); });
t(39, function() { return iterator_to_array(fg(1.5)); });
t(40, function() { return fnest(1); });
t(41, function() { return fl(1.5); });
t(42, function() { return (new T)->m(1.5); });
t(43, function() { return T::s(1.5); });
t(44, function() { return (new T(1.5))->y; });
t(45, function() { return (new T)(1.5); });
t(46, function() { return (new T)->zz(1.5); });
t(47, function() { return $GLOBALS["cl"](1.5); });
t(48, function() { return call_user_func("fq", 1.5); });
t(49, function() { return array_map("fq", [1.5, 2.5]); });
t(50, function() { return $u . fq(1.5); });
t(51, function() { return w() . fq(1.5); });
t(52, function() { return fq(1.5) . $u; });
t(53, function() { return fq(fq(1.5) + 0.5); });
t(54, function() { return fq(1.5) + fn0(2.5); });
t(55, function() { $x = fq(1.5); $y = un(); return $x; });
t(56, function() { try { return fq(1.5); } catch (ErrorException $e) { return "c:" . $e->getLine(); } });
t(57, function() { return fq("7"); });
t(58, function() { return fq(un() ?? 1.5); });
t(59, function() { return fe($u ?? 1.5) . fe(2.5); });
t(60, function() { return (new ReflectionFunction("fq"))->invoke(1.5); });
L::$mode = 'echo'; set_error_handler('h');
t(61, function() { return fe(1.5); });
t(62, function() { return fq(1.5); });
t(63, function() { return f2(1.5, 2.5); });
t(64, function() { return fd(1.5); });
t(65, function() { return fd(y: 2.5); });
t(66, function() { return fn0(1.5); });
t(67, function() { $a = 1.5; return fr($a); });
t(68, function() { return fv(1.5, 2.5); });
t(69, function() { return iterator_to_array(fg(1.5)); });
t(70, function() { return fnest(1); });
t(71, function() { return fl(1.5); });
t(72, function() { return (new T)->m(1.5); });
t(73, function() { return T::s(1.5); });
t(74, function() { return (new T(1.5))->y; });
t(75, function() { return (new T)(1.5); });
t(76, function() { return (new T)->zz(1.5); });
t(77, function() { return $GLOBALS["cl"](1.5); });
t(78, function() { return call_user_func("fq", 1.5); });
t(79, function() { return array_map("fq", [1.5, 2.5]); });
t(80, function() { return $u . fq(1.5); });
t(81, function() { return w() . fq(1.5); });
t(82, function() { return fq(1.5) . $u; });
t(83, function() { return fq(fq(1.5) + 0.5); });
t(84, function() { return fq(1.5) + fn0(2.5); });
t(85, function() { $x = fq(1.5); $y = un(); return $x; });
t(86, function() { try { return fq(1.5); } catch (ErrorException $e) { return "c:" . $e->getLine(); } });
t(87, function() { return fq("7"); });
t(88, function() { return fq(un() ?? 1.5); });
t(89, function() { return fe($u ?? 1.5) . fe(2.5); });
t(90, function() { return (new ReflectionFunction("fq"))->invoke(1.5); });
L::$mode = 'false'; set_error_handler('h');
t(91, function() { return fe(1.5); });
t(92, function() { return fq(1.5); });
t(93, function() { return f2(1.5, 2.5); });
t(94, function() { return fd(1.5); });
t(95, function() { return fd(y: 2.5); });
t(96, function() { return fn0(1.5); });
t(97, function() { $a = 1.5; return fr($a); });
t(98, function() { return fv(1.5, 2.5); });
t(99, function() { return iterator_to_array(fg(1.5)); });
t(100, function() { return fnest(1); });
t(101, function() { return fl(1.5); });
t(102, function() { return (new T)->m(1.5); });
t(103, function() { return T::s(1.5); });
t(104, function() { return (new T(1.5))->y; });
t(105, function() { return (new T)(1.5); });
t(106, function() { return (new T)->zz(1.5); });
t(107, function() { return $GLOBALS["cl"](1.5); });
t(108, function() { return call_user_func("fq", 1.5); });
t(109, function() { return array_map("fq", [1.5, 2.5]); });
t(110, function() { return $u . fq(1.5); });
t(111, function() { return w() . fq(1.5); });
t(112, function() { return fq(1.5) . $u; });
t(113, function() { return fq(fq(1.5) + 0.5); });
t(114, function() { return fq(1.5) + fn0(2.5); });
t(115, function() { $x = fq(1.5); $y = un(); return $x; });
t(116, function() { try { return fq(1.5); } catch (ErrorException $e) { return "c:" . $e->getLine(); } });
t(117, function() { return fq("7"); });
t(118, function() { return fq(un() ?? 1.5); });
t(119, function() { return fe($u ?? 1.5) . fe(2.5); });
t(120, function() { return (new ReflectionFunction("fq"))->invoke(1.5); });
L::$mode = 'throw'; set_error_handler('h');
t(121, function() { return fe(1.5); });
t(122, function() { return fq(1.5); });
t(123, function() { return f2(1.5, 2.5); });
t(124, function() { return fd(1.5); });
t(125, function() { return fd(y: 2.5); });
t(126, function() { return fn0(1.5); });
t(127, function() { $a = 1.5; return fr($a); });
t(128, function() { return fv(1.5, 2.5); });
t(129, function() { return iterator_to_array(fg(1.5)); });
t(130, function() { return fnest(1); });
t(131, function() { return fl(1.5); });
t(132, function() { return (new T)->m(1.5); });
t(133, function() { return T::s(1.5); });
t(134, function() { return (new T(1.5))->y; });
t(135, function() { return (new T)(1.5); });
t(136, function() { return (new T)->zz(1.5); });
t(137, function() { return $GLOBALS["cl"](1.5); });
t(138, function() { return call_user_func("fq", 1.5); });
t(139, function() { return array_map("fq", [1.5, 2.5]); });
t(140, function() { return $u . fq(1.5); });
t(141, function() { return w() . fq(1.5); });
t(142, function() { return fq(1.5) . $u; });
t(143, function() { return fq(fq(1.5) + 0.5); });
t(144, function() { return fq(1.5) + fn0(2.5); });
t(145, function() { $x = fq(1.5); $y = un(); return $x; });
t(146, function() { try { return fq(1.5); } catch (ErrorException $e) { return "c:" . $e->getLine(); } });
t(147, function() { return fq("7"); });
t(148, function() { return fq(un() ?? 1.5); });
t(149, function() { return fe($u ?? 1.5) . fe(2.5); });
t(150, function() { return (new ReflectionFunction("fq"))->invoke(1.5); });
