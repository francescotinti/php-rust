<?php
function t($l,callable $f){echo "$l: ";try{$r=$f();echo json_encode($r),"\n";}catch(\Throwable $e){echo get_class($e),": ",$e->getMessage(),"\n";}}

class A{ static function m($a=0){ return 1; } static function mk(){ return static::m(...); } }
class B extends A{}
t('#1 name', function(){ is_callable(B::mk(), false, $n); return $n; });
t('#2 name base', function(){ is_callable(A::mk(), false, $n); return $n; });
