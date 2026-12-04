<?php
function t(callable $f){static $n=0;echo "#",++$n," ";try{$r=$f();echo "ok ",is_object($r)?get_class($r):var_export($r,true),"\n";}catch(\Throwable $e){echo get_class($e),": ",$e->getMessage()," @",$e->getLine(),"\n";}}
class P{function f(): self{return $this;}} class C extends P{function f(): self{return $this;}} abstract class Q{abstract function g(self $o): static;} class R extends Q{function g(Q $o): static{return $this;}} echo get_class((new C)->f()),get_class((new R)->g(new R)),"\n";
class P2{public ?self $x=null;} class C2 extends P2{public ?self $x=null;} echo "ok2\n";
