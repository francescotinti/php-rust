<?php
class L { static $log = []; static $n = 0; static $mode = 'log'; static $inner = 0; }
function t($l, $f) { L::$log = []; L::$n = 0; L::$inner = 0; echo "#$l "; try { $r = json_encode($f()); } catch (\Throwable $e) { $r = get_class($e) . ': ' . substr($e->getMessage(), 0, 40) . ' @' . $e->getLine(); } echo $r, ' | ', implode(';', L::$log), ' | ', json_encode(error_get_last()['message'] ?? null), "\n"; error_clear_last(); }
function w() { return "5 apples" + 1; }
function un() { $a = []; return $a['nokey']; }
function dp() { return trigger_error('dep', E_USER_DEPRECATED); }
function nt() { return trigger_error('note', E_USER_NOTICE); }
function k() { try { $z = 1; } catch (Exception $e) { return 'KC'; } return 'k'; }
function kw() { try { $z = "3 x" + 1; } catch (ErrorException $e) { return 'KWC'; } return 'kw'; }
function hk($s) { try { return strtoupper(substr($s, 0, 5)); } finally { $q = 1; } }
function h($n, $s, $f, $l) { L::$n++; $m = L::$mode; $tag = $n . ':' . substr($s, 0, 14) . '@' . $l;
  if ($m === 'log') { L::$log[] = $tag; return true; }
  if ($m === 'false') { L::$log[] = $tag; return false; }
  if ($m === 'throw2') { L::$log[] = $tag; if (L::$n == 2) throw new ErrorException($s, 0, $n, $f, $l); return true; }
  if ($m === 'throw1') { L::$log[] = $tag; if (L::$n == 1) throw new ErrorException($s, 0, $n, $f, $l); return true; }
  if ($m === 'raise') { L::$log[] = $tag; if (!L::$inner++) { $x = "9 q" + 1; } return true; }
  if ($m === 'raiseu') { L::$log[] = $tag; if (!L::$inner++) { $x = $undefined_in_handler; } return true; }
  if ($m === 'trig') { L::$log[] = $tag; if (!L::$inner++) { trigger_error('inner', E_USER_WARNING); } return true; }
  if ($m === 'calltry') { L::$log[] = hk($s) . k() . kw(); return true; }
  if ($m === 'restore') { L::$log[] = $tag; if (L::$n == 1) { restore_error_handler(); set_error_handler(function($n, $s) { L::$log[] = 'H2:' . substr($s, 0, 9); return true; }); } return true; }
  if ($m === 'er') { L::$log[] = $tag; if (L::$n == 1) { error_reporting(E_ALL & ~E_WARNING); } return true; }
  if ($m === 'ob') { L::$log[] = $tag; ob_start(); echo 'x'; $y = "2 z" + 1; L::$log[] = ob_get_clean(); return true; }
  if ($m === 'first') { L::$log[] = $tag; return L::$n > 1; }
  return true; }
L::$mode = 'restore'; set_error_handler('h');

set_error_handler('h'); error_reporting(E_ALL); t(1, function() { $x = w(); $y = un(); return 1; });
set_error_handler('h'); error_reporting(E_ALL); t(2, function() { $x = w(); $y = un(); $z = $u; return 1; });
set_error_handler('h'); error_reporting(E_ALL); t(3, function() { $x = w(); $y = un(); $z = $u; $q = dp(); return 1; });
set_error_handler('h'); error_reporting(E_ALL); t(4, function() { return [$u, $v, $w2]; });
set_error_handler('h'); error_reporting(E_ALL); t(5, function() { return w() + un() + w(); });
set_error_handler('h'); error_reporting(E_ALL); t(6, function() { $x = w(); return k(); });
set_error_handler('h'); error_reporting(E_ALL); t(7, function() { $x = w(); $y = un(); return k(); });
set_error_handler('h'); error_reporting(E_ALL); t(8, function() { $x = w(); $y = un(); try { $z = $u; } catch (ErrorException $e) { return 'c'; } return 1; });
set_error_handler('h'); error_reporting(E_ALL); t(9, function() { try { $x = w(); $y = un(); $z = $u; } catch (ErrorException $e) { return 'c:' . substr($e->getMessage(), 0, 9); } return 1; });
set_error_handler('h'); error_reporting(E_ALL); t(10, function() { $x = @w(); $y = un(); $z = @$u; return 1; });
set_error_handler('h'); error_reporting(E_ALL); t(11, function() { $x = w(); $y = @un(); $z = w(); return 1; });
set_error_handler('h'); error_reporting(E_ALL); t(12, function() { $x = dp(); $y = nt(); $z = w(); return 1; });
set_error_handler('h'); error_reporting(E_ALL); t(13, function() { $x = w(); $y = un(); return kw(); });
set_error_handler('h'); error_reporting(E_ALL); t(14, function() { $a = [1]; $s = "$a" . $u . un(); return $s; });
set_error_handler('h'); error_reporting(E_ALL); t(15, function() { $x = w(); $y = un(); echo ''; return 1; });
set_error_handler('h'); error_reporting(E_ALL); t(16, function() { $x = w(); $y = un(); $s = sprintf('%d', 1); return $s; });
set_error_handler('h'); error_reporting(E_ALL); t(17, function() { $x = w(); $c = (static fn() => 1)->bindTo(new stdClass); $y = un(); return $c; });
set_error_handler('h'); error_reporting(E_ALL); t(18, function() { $x = w(); $y = un(); $c = (static fn() => 1)->bindTo(new stdClass); return $c; });
set_error_handler('h'); error_reporting(E_ALL); t(19, function() { $c = (static fn() => 1)->bindTo(new stdClass); $x = w(); $y = un(); return $c; });
set_error_handler('h'); error_reporting(E_ALL); t(20, function() { $o = new stdClass; return $o->a . $o->b . $o->c; });
set_error_handler('h'); error_reporting(E_ALL); t(21, function() { $s = 'ab'; return $s[5] . $s[6] . $u; });
set_error_handler('h'); error_reporting(E_ALL); t(22, function() { $r = []; foreach ([1, 2, 3] as $i) { $r[] = w() + $i; } return $r; });
set_error_handler('h'); error_reporting(E_ALL); t(23, function() { return array_map(fn($i) => $i + un(), [1, 2, 3]); });
set_error_handler('h'); error_reporting(E_ALL); t(24, function() { $x = w(); $y = un(); $g = (function() { try { yield 1; } finally { } })(); return $g->current(); });
set_error_handler('h'); error_reporting(E_ALL); t(25, function() { $x = w(); $y = un(); return intdiv(1, 0); });
set_error_handler('h'); error_reporting(E_ALL); t(26, function() { $x = w(); $y = un(); throw new LogicException('user'); });
set_error_handler('h'); error_reporting(E_ALL); t(27, function() { $x = w(); $y = un(); return strlen(null); });
set_error_handler('h'); error_reporting(E_ALL); t(28, function() { error_reporting(E_ALL & ~E_DEPRECATED); $x = dp(); $y = w(); $z = strlen(null); $q = un(); error_reporting(E_ALL); return 1; });
set_error_handler('h'); error_reporting(E_ALL); t(29, function() { error_reporting(0); $x = w(); $y = un(); error_reporting(E_ALL); $z = $u; return 1; });
set_error_handler('h'); error_reporting(E_ALL); t(30, function() { $x = w(); $y = un(); return error_get_last()['message'] ?? 'none'; });
