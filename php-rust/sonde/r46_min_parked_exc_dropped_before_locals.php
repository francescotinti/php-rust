<?php
class D { function __construct(public $t){} function __destruct(){ echo '!',$this->t; } }
class XE extends LogicException { function __destruct(){ echo '^',$this->getMessage(); } }
function nop(){ }
function t($n,$f){ echo "#$n "; try { $r=$f(); } catch(Throwable $e){ $r=get_class($e).':'.$e->getMessage(); } unset($e); $f=null; echo '|',$r,"\n"; }
t(1,function(){ $r1=new D('5'); try { throw new XE('11'); } finally { echo 'F'; try { throw new RuntimeException('x'); } catch(LogicException $e){ echo 'c'; } } return 'E'; });
t(2,function(){ $r1=new D('5'); try { throw new XE('11'); } finally { nop(); echo 'F'; try { throw new RuntimeException('x'); } catch(LogicException $e){ echo 'c'; } } return 'E'; });
t(3,function(){ $r1=new D('5'); try { throw new XE('11'); } finally { echo 'F'; throw new RuntimeException('x'); } return 'E'; });
t(4,function(){ $r1=new D('5'); try { throw new XE('11'); } finally { nop(); echo 'F'; throw new RuntimeException('x'); } return 'E'; });
t(5,function(){ $r1=new D('5'); try { throw new XE('11'); } finally { nop(); try { nop(); throw new RuntimeException('x'); } finally { echo 'G'; } } return 'E'; });
t(6,function(){ $r1=new D('5'); try { throw new XE('11'); } finally { echo 'F'; try { echo 'i'; throw new RuntimeException('x'); } finally { echo 'G'; } } return 'E'; });
t(7,function(){ $r1=new D('5'); try { try { throw new XE('11'); } finally { nop(); try { throw new RuntimeException('x'); } catch(LogicException $e){ echo 'c'; } } } catch(RuntimeException $z){ echo 'Z'; } echo 'a'; return 'E'; });
t(8,function(){ $r1=new D('5'); $tx=new D('tx'); try { throw new XE('11'); } finally { $tx=null; try { throw new RuntimeException('x'); } catch(LogicException $e){ echo 'c'; } } return 'E'; });
t(9,function(){ $r1=new D('5'); try { return new D('ret'); } finally { nop(); try { throw new RuntimeException('x'); } catch(LogicException $e){ echo 'c'; } } return 'E'; });
t(10,function(){ $r1=new D('5'); foreach([new D('it')] as $v){ try { continue; } finally { nop(); try { throw new RuntimeException('x'); } catch(LogicException $e){ echo 'c'; } } } return 'E'; });
echo "#11 end\n";
