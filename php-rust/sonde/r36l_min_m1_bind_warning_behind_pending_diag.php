<?php
function t($l,$f){ echo "#$l "; try{ echo json_encode($f()),"\n"; }catch(\Throwable $e){ echo get_class($e),': ',$e->getMessage(),"\n"; } }
class A { function m(){ return 1; } }
set_error_handler(function($n,$s,$f,$l){ echo "[E$n:$s]"; return true; });
t(1, fn()=> [$u1, (new A)->m(...)->bindTo(null) === null]);
t(2, function(){ $a=[]; $x=$a['k']; $c=(new A)->m(...); $y=$c->bindTo(null); return $y===null; });
t(3, function(){ $x = "5 apples" + 1; return (fn()=>1)->bindTo(null, 'ArrayObject') === null; });
restore_error_handler();
set_error_handler(function($n,$s,$f,$l){ throw new ErrorException($s); });
t(4, function(){ $c=(new A)->m(...); try { $r = @$u1 . 'x'; return $c->bindTo(null) === null; } catch (ErrorException $e) { return 'caught:'.$e->getMessage(); } });
