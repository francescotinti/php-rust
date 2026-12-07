<?php
function nop(){ }
class D { function __construct(public $t){} function __destruct(){ nop(); echo '!',$this->t; } }
class XE extends LogicException { function __destruct(){ echo '^',$this->getMessage(); } }
function t($n,$f){ echo "#$n "; try { $r=$f(); } catch(Throwable $e){ $r=get_class($e).':'.$e->getMessage(); } unset($e); $f=null; echo '|',$r,"\n"; }
t(1,function(){ $r1=new D('5'); try { throw new XE('11'); } finally { echo 'F'; try { throw new RuntimeException('x'); } catch(LogicException $e){ echo 'c'; } } return 'E'; });
t(2,function(){ $r1=new D('5'); try { throw new XE('11'); } finally { echo 'F'; throw new RuntimeException('x'); } return 'E'; });
t(3,function(){ $r1=new D('5'); try { throw new XE('11'); } finally { echo 'F'; try { throw new RuntimeException('x'); } finally { echo 'G'; } } return 'E'; });
t(4,function(){ $r1=new D('5'); $r2=new D('6'); try { throw new XE('11'); } finally { try { throw new XE('12'); } finally { try { throw new RuntimeException('x'); } catch(DomainException $e){ echo 'c'; } } } return 'E'; });
t(5,function(){ $r1=new D('5'); try { return new XE('ret'); } finally { echo 'F'; try { throw new RuntimeException('x'); } catch(LogicException $e){ echo 'c'; } } return 'E'; });
t(6,function(){ $r1=new D('5'); try { throw new XE('11'); } catch(XE $e){ echo 'C'; throw new RuntimeException('x'); } return 'E'; });
t(7,function(){ $r1=new D('5'); throw new XE('11'); });
echo "#8 end\n";
