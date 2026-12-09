<?php
set_error_handler(function($n,$s,$f,$l){ echo "[$n:$s@$l]"; return true; });
function t($l,$f){ echo "#$l "; try { echo json_encode($f()), "\n"; } catch(Throwable $e){ echo get_class($e),':',$e->getMessage(),"\n"; } }
class CE { public function __construct(public Closure $c = static function() { return 'def'; }, public $d = new stdClass, public array $e = [1]) {} }
t(1, function(){ $o = new CE; return [($o->c)(), $o->d, $o->e]; });
function fd($c = static function() { return 'fd'; }) { return $c(); }
t(2, function(){ return fd(); });
class CM { function m($c = static function() { return 'cm'; }, $n = 1) { return [$c(), $n]; } static function s(Closure $c = static function() { return 's'; }) { return $c(); } }
t(3, function(){ return [(new CM)->m(), CM::s()]; });
t(4, function(){ $o = new CE(d: 5); return [($o->c)(), $o->d]; });
