<?php
$O='';
function e($s){ global $O; $O.=$s; }
function t($n,$f){ global $O; $O=''; try { $r=$f(); } catch(Throwable $x){ $r=get_class($x).':'.$x->getMessage(); } unset($x); $f=null; echo "#$n ",$O,'|',is_scalar($r)||$r===null?var_export($r,true):gettype($r),"\n"; }
function g($a){ foreach($a as $x){ yield $x; } }
class DI implements Iterator { private $i=0; function __construct(private $a,private $t,private $boom=false){}
 function current(): mixed { return $this->a[$this->i]; } function key(): mixed { return $this->i; }
 function next(): void { $this->i++; } function rewind(): void { $this->i=0; } function valid(): bool { return $this->i<count($this->a); }
 function __destruct(){ e('~'.$this->t); if($this->boom) throw new DomainException('d'.$this->t); } }

t(1,function(){ try { throw new RuntimeException('x'); } finally { e('F'); try { try { return 'R1'; } finally { e('f'); throw new LogicException('y'); } } catch(LogicException $e){ e('C'); } e('z'); } return 'E'; });
t(2,function(){ foreach([1,2] as $v){ try { throw new RuntimeException('x'); } finally { e('F'); try { try { return 'R1'; } finally { e('f'); throw new LogicException('y'); } } catch(LogicException $e){ e('C'); } e('z'); } } return 'E'; });
t(3,function(){ try { try { throw new RuntimeException('x'); } finally { e('F'); try { try { return 'R1'; } finally { e('f'); throw new LogicException('y'); } } catch(LogicException $e){ e('C'); } e('z'); } } catch(RuntimeException $e){ e('Q'); } return 'E'; });
t(4,function(){ try { throw new RuntimeException('x'); } finally { e('F'); try { return 'R1'; } finally { e('f'); } } return 'E'; });
t(5,function(){ try { throw new RuntimeException('x'); } finally { e('F'); foreach([1,2] as $v){ try { try { return 'R'.$v; } finally { e('f'); if($v==1) throw new LogicException('y'); } } catch(LogicException $e){ e('C'); } } e('z'); } return 'E'; });
t(6,function(){ try { throw new RuntimeException('x'); } finally { e('F'); try { try { e('a'); } finally { e('f'); throw new LogicException('y'); } } catch(LogicException $e){ e('C'); } e('z'); } return 'E'; });
t(7,function(){ try { try { throw new RuntimeException('x'); } finally { e('F'); try { return 'R1'; } finally { e('f'); throw new LogicException('y'); } } } catch(LogicException $e){ e('C'.get_class($e->getPrevious()??$e)); } return 'E'; });
t(8,function(){ $db=new class { public $log=''; function tx($f){ try { return $f(); } finally { $this->log.='end;'; try { try { return $this->cleanup(); } finally { $this->log.='c;'; throw new LogicException('cleanup'); } } catch(LogicException $e){ $this->log.='swallowed;'; } } } function cleanup(){ return 'cleaned'; } }; try { $r=$db->tx(function(){ throw new RuntimeException('query failed'); }); } catch(RuntimeException $e){ $r='propagated'; } return $db->log.$r; });
