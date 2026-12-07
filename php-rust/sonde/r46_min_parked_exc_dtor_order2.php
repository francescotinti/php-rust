<?php
class D { function __construct(public $t){} function __destruct(){ echo '!',$this->t; } }
class XE extends LogicException { function __destruct(){ echo '^',$this->getMessage(); } }
function t($n,$f){ echo "#$n "; try { $r=$f(); } catch(Throwable $e){ $r=get_class($e).':'.$e->getMessage(); } unset($e); $f=null; echo '|',$r,"\n"; }
t(1,function(){ $r1=new D('5'); try { throw new LogicException('a'); } catch(LogicException $e){ echo 'C'; try { throw new XE('11'); } finally { echo 'F'; } } finally { echo 'F'; try { foreach([1,2] as $v){ throw new RuntimeException('x'); } } catch(LogicException $e){ echo 'c'; } } });
t(2,function(){ $r1=new D('5'); try { throw new LogicException('a'); } catch(LogicException $e){ echo 'C'; throw new XE('11'); } finally { echo 'F'; try { foreach([1,2] as $v){ throw new RuntimeException('x'); } } catch(LogicException $e){ echo 'c'; } } });
t(3,function(){ $r1=new D('5'); try { throw new LogicException('a'); } catch(LogicException $e){ echo 'C'; throw new XE('11'); } finally { echo 'F'; foreach([1,2] as $v){ throw new RuntimeException('x'); } } });
t(4,function(){ $r1=new D('5'); try { throw new LogicException('a'); } catch(LogicException $e){ echo 'C'; throw new XE('11'); } finally { echo 'F'; throw new RuntimeException('x'); } });
t(5,function(){ $r1=new D('5'); foreach([1,2] as $o){ try { throw new LogicException('a'); } catch(LogicException $e){ echo 'C'; throw new XE('11'); } finally { echo 'F'; foreach([1,2] as $v){ throw new RuntimeException('x'); } } } });
t(6,function(){ $r1=new D('5'); foreach([1,2] as $o){ for($i=0;$i<2;$i++){ try { $w=0; do { foreach([1,2] as $v4){ $r1=[new D('6'), throw new LogicException('m')]; } } while($w++<1); } catch(LogicException $e){ echo 'C'; try { throw new XE('11'); } finally { echo 'F'; } } finally { echo 'F'; try { foreach([1,2] as $v){ echo '('; if($v==2) throw new RuntimeException('x'); echo 'c)'; } } catch(LogicException $e){ echo 'c'; } } } } });
echo "#7 end\n";
