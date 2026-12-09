<?php
set_error_handler(function($n,$s,$f,$l){ echo "[$n:$s@$l]"; return true; });
function t($l,$f){ echo "#$l "; try { echo json_encode($f()), "\n"; } catch(Throwable $e){ echo get_class($e),':',$e->getMessage(),"\n"; } }
class DI { private $h = 1; function __debugInfo() { return ['k' => [1, 2], 'o' => new DJ, 5 => 'five']; } } class DJ { public $z = 1; function __debugInfo() { return []; } }
t(1, function(){ return print_r(new DI, true); });
t(2, function(){ return print_r([new DI, 'x' => new DJ], true); });
t(3, function(){ ob_start(); print_r(new DI); return ob_get_clean(); });
t(4, function(){ return print_r(new Random\Engine\Xoshiro256StarStar(4), true); });
t(5, function(){ return var_export(new DJ, true); });
t(6, function(){ mt_srand(1); $a = range(1, 10); shuffle($a); return [$a, str_shuffle('abcdefgh'), array_rand(['a' => 1, 'b' => 2, 'c' => 3]), array_rand([1, 2, 3, 4, 5], 2), mt_rand(0, 99), rand(0, 99), random_int(3, 3)]; });
t(7, function(){ mt_srand(1, MT_RAND_PHP); return [mt_rand(), mt_rand(1, 6), rand(1, 6), mt_rand(0, PHP_INT_MAX) > 0]; });
t(8, function(){ srand(5); return [rand(), mt_rand(), rand(100, 1), mt_getrandmax(), getrandmax()]; });
t(9, function(){ mt_srand(3); return [mt_rand(PHP_INT_MIN, PHP_INT_MAX), mt_rand(0, 0x1FFFFFFFF), mt_rand(-0x200000000, 5)]; });
t(10, function(){ return [defined('MT_RAND_MT19937'), constant('MT_RAND_MT19937')]; });
