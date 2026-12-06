<?php
function t($l,callable $f){echo "$l: ";try{$r=$f();echo json_encode($r),"\n";}catch(\Throwable $e){echo get_class($e),": ",$e->getMessage(),"\n";}}

class G { function __call($n,$a){return ['__call',strlen($n),$a];}
  static function __callStatic($n,$a){return ['__callStatic',strlen($n),$a];} }
$g=new G; $m="\0\0nope"; $A=['a'=>1];
t('#1 fcc named', fn()=>($g->$m(...))(...$A));
t('#2 fcc static named', fn()=>(G::$m(...))(...$A));
t('#3 cufa fcc', fn()=>call_user_func_array($g->$m(...),$A));
