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
#[\Deprecated('old')] function od() { return 'od'; }
#[\Deprecated('old')] function odt() { try { return 'odt'; } finally { } }
class D { #[\Deprecated] function m() { return 'm'; } #[\Deprecated] static function s() { try { return 's'; } finally { } } #[\Deprecated] const C = 'c'; }
function plain() { return od() . 'p'; }
function ptry() { try { return od() . 'p'; } catch (ErrorException $e) { return 'caught'; } }

L::$mode = 'none'; restore_error_handler();
t(1, function() { return od(); });
t(2, function() { return $u . od(); });
t(3, function() { return $u . odt(); });
t(4, function() { $a = [1]; return "$a" . od(); });
t(5, function() { return w() . od(); });
t(6, function() { return [$u, od(), $v]; });
t(7, function() { return od() . $u; });
t(8, function() { return max($u, od()); });
t(9, function() { return (new D)->m() . $u; });
t(10, function() { return $u . (new D)->m(); });
t(11, function() { return $u . D::s(); });
t(12, function() { return w() . D::C; });
t(13, function() { return od() . odt(); });
t(14, function() { return plain(); });
t(15, function() { return ptry(); });
t(16, function() { return $u . plain(); });
t(17, function() { return w() . ptry(); });
t(18, function() { $x = w(); $y = un(); return od(); });
t(19, function() { return call_user_func("od") . $u; });
t(20, function() { return array_map("od", [$u]); });
t(21, function() { try { return $u . od(); } catch (ErrorException $e) { return "c:" . substr($e->getMessage(), 0, 12); } });
t(22, function() { return un() . od() . un(); });
L::$mode = 'log'; set_error_handler('h');
t(23, function() { return od(); });
t(24, function() { return $u . od(); });
t(25, function() { return $u . odt(); });
t(26, function() { $a = [1]; return "$a" . od(); });
t(27, function() { return w() . od(); });
t(28, function() { return [$u, od(), $v]; });
t(29, function() { return od() . $u; });
t(30, function() { return max($u, od()); });
t(31, function() { return (new D)->m() . $u; });
t(32, function() { return $u . (new D)->m(); });
t(33, function() { return $u . D::s(); });
t(34, function() { return w() . D::C; });
t(35, function() { return od() . odt(); });
t(36, function() { return plain(); });
t(37, function() { return ptry(); });
t(38, function() { return $u . plain(); });
t(39, function() { return w() . ptry(); });
t(40, function() { $x = w(); $y = un(); return od(); });
t(41, function() { return call_user_func("od") . $u; });
t(42, function() { return array_map("od", [$u]); });
t(43, function() { try { return $u . od(); } catch (ErrorException $e) { return "c:" . substr($e->getMessage(), 0, 12); } });
t(44, function() { return un() . od() . un(); });
L::$mode = 'echo'; set_error_handler('h');
t(45, function() { return od(); });
t(46, function() { return $u . od(); });
t(47, function() { return $u . odt(); });
t(48, function() { $a = [1]; return "$a" . od(); });
t(49, function() { return w() . od(); });
t(50, function() { return [$u, od(), $v]; });
t(51, function() { return od() . $u; });
t(52, function() { return max($u, od()); });
t(53, function() { return (new D)->m() . $u; });
t(54, function() { return $u . (new D)->m(); });
t(55, function() { return $u . D::s(); });
t(56, function() { return w() . D::C; });
t(57, function() { return od() . odt(); });
t(58, function() { return plain(); });
t(59, function() { return ptry(); });
t(60, function() { return $u . plain(); });
t(61, function() { return w() . ptry(); });
t(62, function() { $x = w(); $y = un(); return od(); });
t(63, function() { return call_user_func("od") . $u; });
t(64, function() { return array_map("od", [$u]); });
t(65, function() { try { return $u . od(); } catch (ErrorException $e) { return "c:" . substr($e->getMessage(), 0, 12); } });
t(66, function() { return un() . od() . un(); });
L::$mode = 'false'; set_error_handler('h');
t(67, function() { return od(); });
t(68, function() { return $u . od(); });
t(69, function() { return $u . odt(); });
t(70, function() { $a = [1]; return "$a" . od(); });
t(71, function() { return w() . od(); });
t(72, function() { return [$u, od(), $v]; });
t(73, function() { return od() . $u; });
t(74, function() { return max($u, od()); });
t(75, function() { return (new D)->m() . $u; });
t(76, function() { return $u . (new D)->m(); });
t(77, function() { return $u . D::s(); });
t(78, function() { return w() . D::C; });
t(79, function() { return od() . odt(); });
t(80, function() { return plain(); });
t(81, function() { return ptry(); });
t(82, function() { return $u . plain(); });
t(83, function() { return w() . ptry(); });
t(84, function() { $x = w(); $y = un(); return od(); });
t(85, function() { return call_user_func("od") . $u; });
t(86, function() { return array_map("od", [$u]); });
t(87, function() { try { return $u . od(); } catch (ErrorException $e) { return "c:" . substr($e->getMessage(), 0, 12); } });
t(88, function() { return un() . od() . un(); });
L::$mode = 'throw'; set_error_handler('h');
t(89, function() { return od(); });
t(90, function() { return $u . od(); });
t(91, function() { return $u . odt(); });
t(92, function() { $a = [1]; return "$a" . od(); });
t(93, function() { return w() . od(); });
t(94, function() { return [$u, od(), $v]; });
t(95, function() { return od() . $u; });
t(96, function() { return max($u, od()); });
t(97, function() { return (new D)->m() . $u; });
t(98, function() { return $u . (new D)->m(); });
t(99, function() { return $u . D::s(); });
t(100, function() { return w() . D::C; });
t(101, function() { return od() . odt(); });
t(102, function() { return plain(); });
t(103, function() { return ptry(); });
t(104, function() { return $u . plain(); });
t(105, function() { return w() . ptry(); });
t(106, function() { $x = w(); $y = un(); return od(); });
t(107, function() { return call_user_func("od") . $u; });
t(108, function() { return array_map("od", [$u]); });
t(109, function() { try { return $u . od(); } catch (ErrorException $e) { return "c:" . substr($e->getMessage(), 0, 12); } });
t(110, function() { return un() . od() . un(); });
