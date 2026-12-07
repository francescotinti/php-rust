<?php
$O='';
function e($s){ global $O; $O.=$s; }
function t($n,$f){ global $O; $O=''; try { $r=$f(); } catch(Throwable $x){ $r=get_class($x).':'.$x->getMessage(); } unset($x); $f=null; echo "#$n ",$O,'|',is_scalar($r)||$r===null?var_export($r,true):gettype($r),"\n"; }
function g($a){ foreach($a as $x){ yield $x; } }
class DI implements Iterator { private $i=0; function __construct(private $a,private $t,private $boom=false){}
 function current(): mixed { return $this->a[$this->i]; } function key(): mixed { return $this->i; }
 function next(): void { $this->i++; } function rewind(): void { $this->i=0; } function valid(): bool { return $this->i<count($this->a); }
 function __destruct(){ e('~'.$this->t); if($this->boom) throw new DomainException('d'.$this->t); } }

t(1,function(){ try { throw new RuntimeException('x'); } finally { e('F'); return 'R'; } });
t(2,function(){ try { try { throw new RuntimeException('x'); } finally { e('F'); } } finally { e('G'); return 'R'; } });
t(3,function(){ try { try { throw new RuntimeException('x'); } finally { e('F'); try { return 'R'; } finally { e('f'); } } } finally { e('G'); } });
t(4,function(){ try { return 'A'; } finally { e('F'); return 'B'; } });
t(5,function(){ try { return 'A'; } finally { e('F'); try { return 'B'; } finally { e('f'); return 'C'; } } });
t(6,function(){ try { try { return 'A'; } finally { e('F'); throw new LogicException('l'); } } catch(LogicException $x){ e('C'); } return 'E'; });
t(7,function(){ try { try { return 'A'; } finally { e('F'); throw new LogicException('l'); } } catch(LogicException $x){ e('C'); } finally { e('G'); } return 'E'; });
t(8,function(){ foreach([1,2] as $v){ try { try { return 'A'; } finally { e('F'); throw new LogicException('l'); } } catch(LogicException $x){ e('C'); } finally { e('G'); } } return 'E'; });
t(9,function(){ try { throw new RuntimeException('x'); } finally { e('F'); foreach([1,2] as $v){ try { continue; } finally { e('f'); } } e('z'); } });
t(10,function(){ try { throw new RuntimeException('x'); } finally { e('F'); foreach([1,2] as $v){ try { break; } finally { e('f'); } } e('z'); } });
t(11,function(){ try { return 'A'; } finally { e('F'); foreach([1,2] as $v){ try { break; } finally { e('f'); } } e('z'); } });
t(12,function(){ foreach([1,2] as $w){ try { continue; } finally { e('F'); foreach([1,2] as $v){ try { break; } finally { e('f'); } } e('z'); } } return 'E'; });
t(13,function(){ foreach([1,2] as $w){ try { break; } finally { e('F'); foreach([1,2] as $v){ try { continue; } finally { e('f'); } } e('z'); } } return 'E'; });
t(14,function(){ try { throw new RuntimeException('x'); } finally { e('F'); try { e('a'); } finally { e('f'); } e('z'); } });
t(15,function(){ try { try { throw new RuntimeException('x'); } finally { e('F'); try { e('a'); } finally { e('f'); } e('z'); } } catch(RuntimeException $x){ e('Q'); } return 'E'; });
t(16,function(){ try { throw new RuntimeException('x'); } finally { e('F'); try { throw new LogicException('l'); } catch(LogicException $x){ e('C'); } finally { e('f'); } e('z'); } });
t(17,function(){ try { try { return 'A'; } finally { e('F'); try { throw new LogicException('l'); } catch(LogicException $x){ e('C'); } e('z'); } } finally { e('G'); } });
t(18,function(){ try { try { throw new RuntimeException('x'); } catch(RuntimeException $x){ e('Q'); return 'A'; } finally { e('F'); } } finally { e('G'); } });
t(19,function(){ try { try { throw new RuntimeException('x'); } catch(RuntimeException $x){ e('Q'); throw new LogicException('l'); } finally { e('F'); } } catch(LogicException $x){ e('C'); } finally { e('G'); } return 'E'; });
t(20,function(){ try { try { return 'A'; } finally { e('F'); } } catch(Exception $x){ e('C'); } finally { e('G'); throw new LogicException('l'); } });
t(21,function(){ try { try { throw new RuntimeException('x'); } finally { e('F'); try { return 'R'; } finally { e('f'); throw new LogicException('l'); } } } catch(LogicException $x){ e('C'); } return 'E'; });
t(22,function(){ try { try { throw new RuntimeException('x'); } finally { e('F'); try { try { return 'R'; } finally { e('f'); throw new LogicException('l'); } } catch(LogicException $x){ e('C'); } } } catch(RuntimeException $x){ e('Q'); } return 'E'; });
t(23,function(){ foreach([1,2] as $v){ try { throw new RuntimeException('x'); } catch(RuntimeException $x){ e('Q'); continue; } finally { e('F'); } } return 'E'; });
t(24,function(){ foreach([1,2] as $v){ try { try { throw new RuntimeException('x'); } finally { e('F'); e("k"); } } catch(Exception $x){} } return 'E'; });
t(25,function(){ $f=function(){ try { return 'i'; } finally { e('f'); } }; try { return 'A'; } finally { e('F'); e($f()); e('z'); } });
t(26,function(){ $f=function(){ try { throw new LogicException('l'); } finally { e('f'); } }; try { return 'A'; } finally { e('F'); try { $f(); } catch(LogicException $x){ e('C'); } e('z'); } });
t(27,function(){ $f=function(){ foreach([1,2] as $v){ try { break; } finally { e('f'); } } return 'i'; }; foreach([1,2] as $w){ try { continue; } finally { e('F'); e($f()); } } return 'E'; });
t(28,function(){ try { try { try { return 'A'; } finally { e('1'); } } finally { e('2'); } } finally { e('3'); } });
t(29,function(){ foreach([1,2] as $a){ try { foreach([1,2] as $b){ try { foreach([1,2] as $c){ try { continue 3; } finally { e('1'); } } } finally { e('2'); } } } finally { e('3'); } } return 'E'; });
t(30,function(){ foreach([1,2] as $a){ try { foreach([1,2] as $b){ try { foreach([1,2] as $c){ try { break 2; } finally { e('1'); } } } finally { e('2'); } e('n'); } e('m'); } finally { e('3'); } } return 'E'; });
