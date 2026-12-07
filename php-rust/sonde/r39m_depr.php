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
t(2, function() { $a = [1]; return "$a" . od(); });
t(3, function() { return w() . od(); });
t(4, function() { return [$u, od(), $v]; });
t(5, function() { return w() . D::C; });
t(6, function() { return od() . odt(); });
t(7, function() { return plain(); });
t(8, function() { return ptry(); });
t(9, function() { return w() . ptry(); });
t(10, function() { $x = w(); $y = un(); return od(); });
t(11, function() { return array_map("od", [$u]); });
t(12, function() { return un() . od() . un(); });
L::$mode = 'log'; set_error_handler('h');
t(13, function() { return od(); });
t(14, function() { $a = [1]; return "$a" . od(); });
t(15, function() { return w() . od(); });
t(16, function() { return [$u, od(), $v]; });
t(17, function() { return w() . D::C; });
t(18, function() { return od() . odt(); });
t(19, function() { return plain(); });
t(20, function() { return ptry(); });
t(21, function() { return w() . ptry(); });
t(22, function() { $x = w(); $y = un(); return od(); });
t(23, function() { return array_map("od", [$u]); });
t(24, function() { return un() . od() . un(); });
L::$mode = 'echo'; set_error_handler('h');
t(25, function() { return od(); });
t(26, function() { $a = [1]; return "$a" . od(); });
t(27, function() { return w() . od(); });
t(28, function() { return [$u, od(), $v]; });
t(29, function() { return w() . D::C; });
t(30, function() { return od() . odt(); });
t(31, function() { return plain(); });
t(32, function() { return ptry(); });
t(33, function() { return w() . ptry(); });
t(34, function() { $x = w(); $y = un(); return od(); });
t(35, function() { return array_map("od", [$u]); });
t(36, function() { return un() . od() . un(); });
L::$mode = 'false'; set_error_handler('h');
t(37, function() { return od(); });
t(38, function() { $a = [1]; return "$a" . od(); });
t(39, function() { return w() . od(); });
t(40, function() { return [$u, od(), $v]; });
t(41, function() { return w() . D::C; });
t(42, function() { return od() . odt(); });
t(43, function() { return plain(); });
t(44, function() { return ptry(); });
t(45, function() { return w() . ptry(); });
t(46, function() { $x = w(); $y = un(); return od(); });
t(47, function() { return array_map("od", [$u]); });
t(48, function() { return un() . od() . un(); });
L::$mode = 'throw'; set_error_handler('h');
t(49, function() { return od(); });
t(50, function() { $a = [1]; return "$a" . od(); });
t(51, function() { return w() . od(); });
t(52, function() { return [$u, od(), $v]; });
t(53, function() { return w() . D::C; });
t(54, function() { return od() . odt(); });
t(55, function() { return plain(); });
t(56, function() { return ptry(); });
t(57, function() { return w() . ptry(); });
t(58, function() { $x = w(); $y = un(); return od(); });
t(59, function() { return array_map("od", [$u]); });
t(60, function() { return un() . od() . un(); });
