<?php
class D { function __construct(public $t){} function __destruct(){ echo '!',$this->t; } }
class XE extends LogicException { function __destruct(){ echo '^',$this->getMessage(); } }
function t($n,$f){ echo "#$n "; try { $r=$f(); } catch(Throwable $e){ $r=get_class($e).':'.$e->getMessage().($e->getPrevious()?'<'.get_class($e->getPrevious()):''); } unset($e); $f=null; echo '|',$r,"\n"; }
t(1,function(){ $r1=new D('5'); try { throw new XE('11'); } finally { echo 'F'; foreach([1,2] as $v){ throw new RuntimeException('x'); } } });
t(2,function(){ $r1=new D('5'); try { throw new XE('11'); } finally { echo 'F'; throw new RuntimeException('x'); } });
t(3,function(){ $r1=new D('5'); try { throw new XE('11'); } finally { echo 'F'; try { foreach([1,2] as $v){ throw new RuntimeException('x'); } } catch(LogicException $e){ echo 'C'; } } });
t(4,function(){ $r1=new D('5'); foreach([1] as $z){ try { throw new XE('11'); } finally { echo 'F'; try { foreach([1,2] as $v){ throw new RuntimeException('x'); } } catch(LogicException $e){ echo 'C'; } } } });
t(5,function(){ $r1=new D('5'); try { try { throw new XE('11'); } finally { echo 'F'; try { foreach([1,2] as $v){ throw new RuntimeException('x'); } } catch(LogicException $e){ echo 'C'; } } } catch(RuntimeException $q){ echo 'Q',$q->getPrevious()?'p':'-'; } echo 'a'; $q=null; echo 'b'; return 'E'; });
t(6,function(){ $r1=new D('5'); try { try { throw new XE('11'); } finally { echo 'F'; try { foreach([1,2] as $v){ throw new XE('12'); } } catch(LogicException $e){ echo 'C'; } echo 'g'; } } catch(LogicException $q){ echo 'Q',$q->getMessage(); } echo 'a'; $e=null; echo 'b'; $q=null; echo 'c'; return 'E'; });
echo "#7 end\n";
