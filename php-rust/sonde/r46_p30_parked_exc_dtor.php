<?php
$O='';
function e($s){ global $O; $O.=$s; }
function t($n,$f){ global $O; $O=''; echo "#$n "; try { $r=$f(); } catch(Throwable $e){ $r=get_class($e).':'.$e->getMessage(); } unset($e); $f=null; echo $O,'|',is_scalar($r)||$r===null?var_export($r,true):gettype($r),"\n"; }
class D { function __construct(public $t){} function __destruct(){ e('!'.$this->t); } function m(...$a){ return $this; } }
class XE extends LogicException { function __destruct(){ e('^'.$this->getMessage()); } }
class DI implements Iterator { private $i=0; function __construct(private $a,private $t){}
 function current(): mixed { return $this->a[$this->i]; } function key(): mixed { return $this->i; }
 function next(): void { $this->i++; } function rewind(): void { $this->i=0; } function valid(): bool { return $this->i<count($this->a); }
 function __destruct(){ e('~'.$this->t); } }
function thr(...$a){ throw new LogicException('l'); }
function g($a){ foreach($a as $x){ yield $x; } }

t(1,function(){ $r1=new D('5'); try { throw new XE('11'); } finally { e('F'); try { throw new RuntimeException('x'); } catch(LogicException $e){ e('c'); } } return 'E'; });
t(2,function(){ $r1=new D('5'); try { throw new XE('11'); } finally { e('F'); throw new RuntimeException('x'); } return 'E'; });
t(3,function(){ $r1=new D('5'); try { throw new XE('11'); } finally { e('F'); try { throw new RuntimeException('x'); } finally { e('G'); } } return 'E'; });
t(4,function(){ $r1=new D('5'); try { throw new XE('11'); } finally { e('F'); foreach([1,2] as $v){ throw new RuntimeException('x'); } } return 'E'; });
t(5,function(){ $r1=new D('5'); $r2=new D('6'); try { thr(); } catch(LogicException $e){ e('C'); throw new XE('11'); } finally { e('F'); try { foreach([1,2] as $v){ throw new RuntimeException('x'); } } catch(LogicException $e){ e('c'); } } return 'E'; });
t(6,function(){ $r1=new D('5'); try { try { throw new XE('11'); } finally { e('F'); try { throw new RuntimeException('x'); } catch(LogicException $e){ e('c'); } } } catch(RuntimeException $z){ e('Z'); } e('a'); return 'E'; });
t(7,function(){ $r1=new D('5'); try { try { throw new XE('11'); } finally { e('F'); try { throw new RuntimeException('x'); } catch(LogicException $e){ e('c'); } } } finally { e('H'); } return 'E'; });
t(8,function(){ $r1=new D('5'); try { throw new XE('11'); } finally { try { throw new XE('12'); } finally { try { throw new RuntimeException('x'); } catch(DomainException $e){ e('c'); } } } return 'E'; });
t(9,function(){ $r1=new D('5'); try { return new XE('ret'); } finally { e('F'); try { throw new RuntimeException('x'); } catch(LogicException $e){ e('c'); } } return 'E'; });
t(10,function(){ $r1=new D('5'); foreach(new DI([1,2],'i') as $v){ try { throw new XE('11'); } finally { e('F'); try { throw new RuntimeException('x'); } catch(LogicException $e){ e('c'); } } } return 'E'; });
t(11,function(){ $f=function(){ $r1=new D('5'); try { throw new XE('11'); } finally { e('F'); try { throw new RuntimeException('x'); } catch(LogicException $e){ e('c'); } } }; try { $f(); } catch(RuntimeException $q){ e('Q'); } e('a'); return 'E'; });
t(12,function(){ $g=(function(){ $r1=new D('5'); try { yield 1; throw new XE('11'); } finally { e('F'); try { throw new RuntimeException('x'); } catch(LogicException $e){ e('c'); } } })(); try { foreach($g as $v){ e('v'); } } catch(RuntimeException $q){ e('Q'); } e('a'); return 'E'; });
t(13,function(){ $r1=new D('5'); try { throw new XE('11'); } catch(XE $e){ e('C'); throw new RuntimeException('x'); } return 'E'; });
t(14,function(){ $r1=new D('5'); try { throw new XE('11'); } finally { e('F'); return 'R'; } });
t(15,function(){ $r1=new D('5'); foreach([1,2] as $v){ try { try { throw new XE('1'.$v); } finally { e('F'); } } catch(XE $q){ e('q'); } } e('a'); return 'E'; });
t(16,function(){ $r1=new D('5'); try { throw new XE('11'); } finally { e('F'); try { return 'R'; } finally { e('G'); } } });
echo "#17 end\n";
