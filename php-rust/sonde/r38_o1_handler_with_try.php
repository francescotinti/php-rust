<?php
function t($l, $f) { echo "#$l "; try { echo json_encode($f()), "\n"; } catch (\Throwable $e) { echo get_class($e), ': ', substr($e->getMessage(), 0, 50), ' @', $e->getLine(), "\n"; } }
function w() { return "5 apples" + 1; }
function un() { $a = []; return $a['nokey']; }
function k() { try { $z = 1; } catch (Exception $e) {} return 2; }
class D { function __destruct() { try { $a = 1; } finally { $b = 1; } } }
class L { static $n = 0; static $log = []; static function h($n, $s, $f, $l) { if (++self::$n > 60) { echo "LOOP"; exit(3); } try { self::$log[] = "$s@$l"; echo "[L $s @$l]"; } catch (Throwable $e) { echo '[handler caught]'; } finally { $q = 1; } return true; } }
set_error_handler(['L', 'h']);
t(1, function() { $x = w(); echo 'a'; return 1; });
t(2, function() { $x = w(); $y = un(); echo 'a'; return 1; });
t(3, function() { $x = w(); $y = un(); $z = w(); echo 'a'; return 1; });
t(4, function() { return strlen($u . $v); });
t(5, function() { return strlen($u . $v . $w); });
t(6, function() { return max($u, $v, k()); });
t(7, function() { $x = w(); $y = un(); try { echo 'b'; } catch (ErrorException $e) { return 'c'; } return 1; });
t(8, function() { try { $x = w(); $y = un(); } catch (ErrorException $e) { return 'c'; } return 1; });
t(9, function() { $o = new D; return strlen($u . ($o = null)); });
t(10, function() { $o = new D; $x = w(); unset($o); echo 'u'; return 1; });
t(11, function() { $a = [new D]; return count([$u, array_pop($a)]) . strlen($v . ($a = 1)); });
t(12, function() { $x = [$u, $v]; return count($x); });
t(13, function() { $a = []; return $a['p'] . $a['q']; });
t(14, function() { $a = [1]; return "$a" . "$a"; });
t(15, function() { $r = []; foreach ([1, 2] as $i) { $r[] = $u . $i; } return $r; });
t(16, function() { return w() + w(); });
t(17, function() { return [w(), un(), w()]; });
t(18, function() { $s = 'ab'; return $s[5] . $s[6]; });
t(19, function() { $o = new stdClass; return $o->a . $o->b; });
t(20, function() { return (int) "1x" + (int) $u + intdiv(4, 2) . $v; });
t(21, function() { $x = $u; $y = $v; return k(); });
t(22, function() { $x = $u; $y = $v; return [k(), strlen('a')]; });
t(23, function() { echo $u, $v, "|"; return 1; });
t(24, function() { printf('%s%s|', $u, $v); return 1; });
t(25, function() { return array_map(fn($q) => $q . $u, [1, 2]); });
t(26, function() { $x = w(); try { $y = un(); } finally { echo '[f]'; } return 1; });
echo "\n", L::$n, "\n";
