<?php
function t($n,$f){ echo "#$n "; $f(); echo "|\n"; }
class C { public $p; }
class D { function h() { unset($this->a); } }
t(1,function(){ $m='a'; $q=[1]; set_error_handler(function($n,$s) use(&$m){ echo "[H:$s]"; $m = 100; }); $m .= $q; echo json_encode($m); });
t(2,function(){ $c=new C; unset($c->p); set_error_handler(function($n,$s) use($c){ echo "[H:$s]"; $c->p = 100; }); $c->p++; echo json_encode($c->p); });
t(3,function(){ $c=new C; unset($c->p); set_error_handler(function($n,$s) use($c){ echo "[H:$s]"; $c->p = 100; }); ++$c->p; echo json_encode($c->p); });
t(4,function(){ $c=new C; set_error_handler(function($n,$s) use($c){ echo "[H:$s]"; unset($c->d); }); $c->d = 5; echo json_encode($c->d); });
t(5,function(){ $c=new C; set_error_handler(function($n,$s) use($c){ echo "[H:$s]"; unset($c->d); }); $c->d++; echo json_encode($c->d); });
t(6,function(){ $c=new D; set_error_handler([$c,'h']); $c->a += 5; echo json_encode($c->a); });
t(7,function(){ $c=new D; set_error_handler([$c,'h']); (++$c->a); echo json_encode($c->a); });
t(8,function(){ $c=new C; set_error_handler(function() use($c){ unset($c->p); }); unset($c->p); $v = ($c->p++); echo json_encode([$c->p, $v]); });
t(9,function(){ $c=new C; set_error_handler(function() use($c){ unset($c->p); }); unset($c->p); $v = (--$c->p); echo json_encode([$c->p, $v]); });
