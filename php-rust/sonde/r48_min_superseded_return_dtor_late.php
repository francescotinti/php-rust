<?php
class D { public $n; function __construct($n){ $this->n=$n; } function __destruct(){ echo '~',$this->n; } }
class XE extends Exception {}
function t($n,$f){ echo "\n#$n "; try { $r=$f(); echo '|',is_object($r)?'obj':var_export($r,true); } catch(Throwable $e){ echo '|T ',$e->getMessage(); } unset($e,$r); }
t(1,function(){ try { return new D('R'); } finally { return 'x'; } });
t(2,function(){ $l=new D('L'); try { return new D('R'); } finally { return 'x'; } });
t(3,function(){ $l=new D('L'); try { return new D('R'); } finally { echo 'f'; try { return 'x'; } finally { echo 'g'; } } });
t(4,function(){ $l=new D('L'); try { try { return new D('R'); } finally { return 'x'; } } finally { echo 'F'; } });
t(5,function(){ $l=new D('L'); try { try { return new D('R'); } finally { echo 'f'; } } finally { echo 'F'; return 'x'; } });
t(6,function(){ $l=new D('L'); try { return new D('R'); } finally { echo 'f'; throw new XE('e'); } });
t(7,function(){ $l=new D('L'); try { try { return new D('R'); } finally { echo 'f'; throw new XE('e'); } } catch(XE $e){ echo 'c'; } echo 'after'; return 1; });
t(8,function(){ $l=new D('L'); try { try { return new D('R'); } finally { return new D('S'); } } finally { echo 'F'; return 'x'; } });
t(9,function(){ $l=new D('L'); try { return new D('R'); } finally { try { throw new XE('q'); } catch(XE $e){ echo 'c'; } return 'x'; } });
t(10,function(){ $l=new D('L'); try { try { return new D('R'); } finally { return 'x'; } } finally { echo 'F'; throw new XE('e'); } });
t(11,function(){ $f=function(){ $l=new D('L'); try { return new D('R'); } finally { try { return 'd'; } finally { throw new XE('e'); } } }; try { try { return $f(); } finally { echo 'F'; } } catch(XE $z){ echo 'Z'; return 'z'; } });
t(12,function(){ $g=(function(){ $l=new D('L'); yield 1; try { return new D('R'); } finally { return 'x'; } })(); foreach($g as $v){ echo $v; } echo 'A'; return $g->getReturn(); });
t(13,function(){ $l=new D('L'); try { return new D('R'); } finally { echo 'f'; try { return new D('S'); } finally { echo 'g'; return 'x'; } } });
t(14,function(){ $l=new D('L'); try { return [new D('R')]; } finally { echo 'f'; return 'x'; echo 'never'; } });
echo "\n#15 end\n";
