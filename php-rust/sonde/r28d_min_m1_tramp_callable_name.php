<?php
function t($l,callable $f){echo "$l: ";try{$r=$f();echo json_encode($r),"\n";}catch(\Throwable $e){echo get_class($e),": ",$e->getMessage(),"\n";}}

class B{ private static function pv($a=1){return 'B::pv';} static function mk(){ return static::pv(...); }
  static function __callStatic($n,$a){return ['cs',$n,$a];} }
class E extends B{ private static function pv($q=1){return 'E::pv';} }
t('#1 name', function(){ is_callable(E::mk(), false, $n); return $n; });
t('#2 call', fn()=>(E::mk())(4));
