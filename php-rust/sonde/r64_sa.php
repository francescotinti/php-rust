<?php
set_error_handler(function($n,$s,$f,$l){ echo "[$n:$s@$l]"; return true; });
function t($l,$f){ echo "#$l "; try { echo json_encode($f()), "\n"; } catch(Throwable $e){ echo get_class($e),':',$e->getMessage(),"\n"; } }
#[\Deprecated("gone", since: "3.1")] const GC = 5;
#[\Deprecated] const GD = 6; const GE = 7;
const OK = 1;
class St { public static private(set) int $n = 1; public static protected(set) array $a = []; protected static private(set) int $p = 0; static function inc() { self::$a[] = 1; return ++self::$n; } }
class St2 extends St { static function w() { static::$a[] = 2; return count(self::$a); } static function x() { self::$n = 5; } }
t(1, function(){ return [GC, GD, GE, OK, \GC]; });
t(2, function(){ return [defined('GC'), constant('OK')]; });
t(3, function(){ St::inc(); return [St::$n, St::$a]; });
t(4, function(){ St::$n = 9; return St::$n; });
t(5, function(){ St::$n++; return St::$n; });
t(6, function(){ St::$n += 2; return St::$n; });
t(7, function(){ St::$a[] = 5; return St::$a; });
t(8, function(){ $r = &St::$n; return 1; });
t(9, function(){ return [St2::w(), St::$a]; });
t(10, function(){ St2::x(); return St::$n; });
t(11, function(){ $c = 'St'; $c::$n = 3; return 1; });
t(12, function(){ $c = 'St'; $p = 'a'; $c::$$p = []; return 1; });
t(13, function(){ unset(St::$a[0]); return St::$a; });
t(14, function(){ return St::$p; });
