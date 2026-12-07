<?php
class D{ function __construct(public $t){} function __destruct(){ echo "~",$this->t,"\n"; } }
function t($n,$f){ echo "#$n "; $r=$f(); echo '|',$r===null?'null':'cl',"\n"; }
t(1,function(){ $c=static function(){ return 1; }; $r=$c->bindTo(new D('1')); echo "after "; return $r; });
t(2,function(){ $c=function(){ return 1; }; $r=@$c->bindTo(new D('2'),'ArrayObject'); echo "after "; return $r; });
t(3,function(){ $c=static function(){ return 1; }; $r=Closure::bind($c,new D('3')); echo "after "; return $r; });
t(4,function(){ $c=static function(){ return 1; }; $o=new D('4'); $r=$c->bindTo($o); $o=null; echo "after "; return $r; });
t(5,function(){ $c=static fn()=>1; $r=@$c->bindTo(new D('5')); echo "after "; return $r; });
set_error_handler(fn()=>true);
t(6,function(){ $c=static function(){ return 1; }; $r=$c->bindTo(new D('6')); echo "after "; return $r; });
t(7,function(){ $c=(new ArrayObject([]))->count(...); $r=$c->bindTo(new D('7')); echo "after "; return $r; });
echo "end\n";
