<?php
set_error_handler(function($n,$s,$f,$l){ echo "[$n:$s@$l]"; return true; });
function t($l,$f){ echo "#$l "; try { echo json_encode($f()), "\n"; } catch(Throwable $e){ echo get_class($e),':',$e->getMessage(),"\n"; } }
class K { #[\Deprecated] const A = 1; const C = self::A + 1; const D = [self::A, self::A]; public $p = self::A; static $s = K::A; function f($x = self::A) { return $x; } }
t(1, function(){ return [K::C, K::C, K::D]; });
t(2, function(){ return [(new K)->p, (new K)->p, K::$s, K::$s]; });
t(3, function(){ $k = new K; return [$k->f(), $k->f(), $k->f(2)]; });
t(4, function(){ return [(new ReflectionClassConstant('K', 'C'))->getValue(), (new ReflectionClass('K'))->getConstants(), (new ReflectionClassConstant('K', 'A'))->getValue(), (new ReflectionClass('K'))->getConstant('A')]; });
t(5, function(){ static $z = K::A; return [$z, K::A]; });
t(6, function(){ return [isset(K::D[0]), K::A <=> 1, match(1) { K::A => 'm' }]; });
