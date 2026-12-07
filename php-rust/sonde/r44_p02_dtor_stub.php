<?php
$O='';
function e($s){ global $O; $O.=$s; }
function t($n,$f){ global $O; $O=''; try { $r=$f(); } catch(Throwable $x){ $r=get_class($x).':'.$x->getMessage(); } unset($x); $f=null; echo "#$n ",$O,'|',is_scalar($r)||$r===null?var_export($r,true):gettype($r),"\n"; }
function g($a){ foreach($a as $x){ yield $x; } }
class DI implements Iterator { private $i=0; function __construct(private $a,private $t,private $boom=false){}
 function current(): mixed { return $this->a[$this->i]; } function key(): mixed { return $this->i; }
 function next(): void { $this->i++; } function rewind(): void { $this->i=0; } function valid(): bool { return $this->i<count($this->a); }
 function __destruct(){ e('~'.$this->t); if($this->boom) throw new DomainException('d'.$this->t); } }

t(1,function(){ foreach([1,2] as $a){ foreach(new DI([1,2],'i') as $b){ try { continue 2; } finally { e('F'); } } } return 'E'; });
t(2,function(){ foreach([1,2] as $a){ try { foreach(new DI([1,2],'i') as $b){ continue 2; } } finally { e('F'); } } return 'E'; });
t(3,function(){ try { foreach([1,2] as $a){ foreach(new DI([1,2],'i',true) as $b){ try { continue 2; } finally { e('F'); } } } } catch(DomainException $x){ e('D'); } return 'E'; });
t(4,function(){ foreach([1,2] as $a){ try { foreach(new DI([1,2],'i',true) as $b){ try { break; } finally { e('F'); } } e('n'); } catch(DomainException $x){ e('D'); } } return 'E'; });
t(5,function(){ foreach([1,2] as $a){ try { foreach(new DI([1,2],'i',true) as $b){ try { continue 2; } finally { e('F'); } } e('n'); } catch(DomainException $x){ e('D'); } finally { e('G'); } } return 'E'; });
t(6,function(){ foreach([1,2] as $a){ try { foreach(new DI([1,2],'i',true) as $b){ try { return 'R'; } finally { e('F'); } } e('n'); } catch(DomainException $x){ e('D'); } finally { e('G'); } } return 'E'; });
t(7,function(){ foreach([1,2] as $a){ try { foreach(new DI([1,2],'i',true) as $b){ goto L; } L: e('n'); } catch(DomainException $x){ e('D'); } } return 'E'; });
t(8,function(){ foreach([1,2] as $a){ try { foreach(new DI([1],'i',true) as $b){ e('b'); } e('n'); } catch(DomainException $x){ e('D'); } } return 'E'; });
t(9,function(){ foreach(new DI([1,2],'o') as $a){ try { foreach(new DI([1,2],'i') as $b){ throw new LogicException('l'); } } catch(LogicException $x){ e('C'); } } return 'E'; });
t(10,function(){ foreach(new DI([1,2],'o') as $a){ try { foreach(new DI([1,2],'i') as $b){ throw new LogicException('l'); } } finally { e('F'); } e('n'); } return 'E'; });
t(11,function(){ try { foreach(new DI([1,2],'o') as $a){ try { foreach(new DI([1,2],'i') as $b){ throw new LogicException('l'); } } finally { e('F'); } } } catch(LogicException $x){ e('C'); } return 'E'; });
t(12,function(){ foreach(new DI([1,2],'o') as $a){ try { try { foreach(new DI([1,2],'i') as $b){ break 2; } } finally { e('F'); } } finally { e('G'); } } e('x'); return 'E'; });
t(13,function(){ foreach(new DI([1,2],'o') as $a){ try { foreach(new DI([1,2],'i') as $b){ try { return 'R'; } finally { e('F'); } } } finally { e('G'); } } return 'E'; });
t(14,function(){ foreach(new DI([1,2],'o') as $a){ try { foreach(new DI([1,2],'i') as $b){ try { goto L; } finally { e('F'); } } } finally { e('G'); } } L: e('x'); return 'E'; });
t(15,function(){ $it=new DI([1,2],'k'); foreach($it as $a){ try { break; } finally { e('F'); } } e('x'); $it=null; e('y'); return 'E'; });
t(16,function(){ $it=new DI([1,2],'k'); foreach($it as $a){ try { throw new LogicException('l'); } catch(LogicException $x){ e('C'); break; } finally { e('F'); } } e('x'); $it=null; e('y'); return 'E'; });
t(17,function(){ $it=new DI([1,2],'k'); try { foreach($it as $a){ throw new LogicException('l'); } } catch(LogicException $x){ e('C'); } e('x'); $it=null; e('y'); return 'E'; });
t(18,function(){ try { foreach(new DI([1,2],'o',true) as $a){ throw new LogicException('l'); } } catch(LogicException $x){ e('C'); } catch(DomainException $x){ e('D'.($x->getPrevious()?get_class($x->getPrevious()):'-')); } return 'E'; });
t(19,function(){ foreach([1,2] as $a){ try { foreach(new DI([1,2],'i') as $b){ try { continue 2; } finally { e('F'); throw new LogicException('l'); } } } catch(LogicException $x){ e('C'); } } return 'E'; });
t(20,function(){ foreach([1,2] as $a){ try { foreach(new DI([1,2],'i') as $b){ try { break 2; } finally { e('F'); throw new LogicException('l'); } } } catch(LogicException $x){ e('C'); } e('n'); } return 'E'; });
t(21,function(){ foreach([1,2] as $a){ foreach(new DI([1,2],'i') as $b){ try { try { continue 2; } finally { e('F'); } } finally { e('G'); } } } return 'E'; });
t(22,function(){ foreach([1,2] as $a){ try { foreach(new DI([1,2],'i') as $b){ foreach(new DI([3],'j') as $c){ try { continue 3; } finally { e('F'); } } } } finally { e('G'); } } return 'E'; });
t(23,function(){ for($i=0;$i<2;$i++){ foreach(new DI([1,2],'i') as $b){ try { continue 2; } finally { e('F'); } } } return 'E'; });
t(24,function(){ $w=0; while($w++<2){ try { foreach(new DI([1,2],'i') as $b){ switch($b){ case 1: continue 3; } } } finally { e('F'); } } return 'E'; });
t(25,function(){ foreach([1,2] as $a){ switch($a){ case 1: try { foreach(new DI([1,2],'i') as $b){ break 2; } } finally { e('F'); } e('n'); break; default: e('d'); } e('m'); } return 'E'; });
t(26,function(){ foreach(new DI([1,2],'o') as $a){ try { try { throw new LogicException('l'); } finally { e('F'); foreach(new DI([1],'f') as $z){ e('z'); } } } catch(LogicException $x){ e('C'); } } return 'E'; });
t(27,function(){ foreach(new DI([1,2],'o') as $a){ try { try { continue; } finally { e('F'); foreach(new DI([1,2],'f') as $z){ try { break; } finally { e('f'); } } } } finally { e('G'); } } return 'E'; });
t(28,function(){ foreach(new DI([1,2],'o') as $a){ try { return 'R'; } finally { e('F'); foreach(new DI([1,2],'f') as $z){ try { throw new LogicException('l'); } catch(LogicException $x){ e('C'); } } } } return 'E'; });
