<?php
class D{ function __construct(public $t){} function __destruct(){ echo "~",$this->t; } }
function t($n,$f){ echo "#$n "; $r=$f(); echo '|',$r,"\n"; }
set_error_handler(function($n,$s){ echo "[W]"; return true; });
t(1,function(){ $c=static function(){ return 1; }; $r=$c->bindTo(new D('1')); return $r===null?'null':'cl'; });
t(2,function(){ $c=static function(){ return 1; }; $r=$c->bindTo(new D('2')); echo 'a'; return $r===null?'null':'cl'; });
t(3,function(){ $c=static function(){ return 1; }; $r=$c->bindTo(new D('3')); echo 'a'; echo 'b'; return 'x'; });
t(4,function(){ $c=static function(){ return 1; }; $r=[$c->bindTo(new D('4')), print('p')]; echo 'a'; return 'x'; });
function f5(){ $c=static function(){ return 1; }; $c->bindTo(new D('5')); }
t(5,function(){ f5(); echo 'a'; return 'x'; });
t(6,function(){ $c=static function(){ return 1; }; foreach([1,2] as $i){ $c->bindTo(new D('6'.$i)); echo 'i'; } return 'x'; });
echo "end\n";
