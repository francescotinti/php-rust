<?php
$O='';
function e($s){ global $O; $O.=$s; }
function t($n,$f){ global $O; $O=''; echo "#$n "; try { $r=$f(); } catch(Throwable $x){ $r=get_class($x).':'.$x->getMessage().($x->getPrevious()?'<'.get_class($x->getPrevious()):''); } unset($x); $f=null; echo $O,'|',is_scalar($r)||$r===null?var_export($r,true):gettype($r),"\n"; }
function g($a){ foreach($a as $x){ yield $x; } }
class DI implements Iterator { private $i=0; function __construct(private $a,private $t,private $boom=false){}
 function current(): mixed { return $this->a[$this->i]; } function key(): mixed { return $this->i; }
 function next(): void { $this->i++; } function rewind(): void { $this->i=0; } function valid(): bool { return $this->i<count($this->a); }
 function __destruct(){ e('~'.$this->t); if($this->boom) throw new DomainException('d'.$this->t); } }
class D { function __construct(public $t,public $boom=false){} function __destruct(){ e('~'.$this->t); if($this->boom) throw new DomainException('d'.$this->t); } function m(...$a){ return $this; } }
function id(...$a){ return $a[0]??null; }
function thr($m='l'){ throw new LogicException($m); }
class A1 extends Exception{} class B1 extends Exception{} class C1 extends Exception{}
t(1,function(){ try { throw new A1('a'); } finally { try { try { try { return 'R'; } finally { e('1'); throw new B1('b'); } } finally { e('2'); } } catch(B1 $x){ e('c'); } e('3'); } });
t(2,function(){ try { throw new A1('a'); } finally { try { try { throw new B1('b'); } finally { try { return 'R'; } finally { e('1'); throw new C1('c'); } } } catch(C1 $x){ e('c'); } e('3'); } });
t(3,function(){ try { throw new A1('a'); } finally { try { try { throw new B1('b'); } finally { try { return 'R'; } finally { e('1'); throw new C1('c'); } } } catch(B1 $x){ e('b'); } e('3'); } });
t(4,function(){ try { try { throw new A1('a'); } finally { try { throw new B1('b'); } finally { e('1'); return 'R'; } } } finally { e('2'); } });
t(5,function(){ try { try { throw new A1('a'); } finally { try { throw new B1('b'); } finally { try { return 'R'; } finally { e('1'); } } } } catch(Exception $x){ e('X'.get_class($x)); } return 'E'; });
t(6,function(){ foreach([1,2] as $i){ try { throw new A1('a'.$i); } finally { foreach([1,2] as $j){ try { continue; } finally { e('f'); } } e('g'); } } return 'E'; });
t(7,function(){ foreach([1,2] as $i){ try { try { throw new A1('a'.$i); } finally { foreach([1,2] as $j){ try { break; } finally { e('f'); } } e('g'); } } catch(A1 $x){ e('C'); } } return 'E'; });
t(12,function(){ try { try { throw new A1('a'); } finally { try { try { goto L; } finally { e('1'); throw new B1('b'); } L: e('l'); } catch(B1 $x){ e('c'); } } } catch(A1 $x){ e('A'); } return 'E'; });
t(13,function(){ $g=(function(){ try { throw new A1('a'); } finally { try { try { return 'R'; } finally { e('1'); yield 1; throw new B1('b'); } } catch(B1 $x){ e('c'); yield 2; } e('3'); } })(); try { foreach($g as $v){ e($v); } } catch(A1 $x){ e('A'); } return $g->valid()?'v':'d'; });
t(14,function(){ $g=(function(){ try { try { yield 1; throw new A1('a'); } finally { e('1'); yield 2; return 'R'; } } finally { e('2'); yield 3; } })(); foreach($g as $v){ e($v); } return $g->getReturn(); });
t(16,function(){ $g=(function(){ try { try { throw new A1('a'); } finally { try { yield 1; } finally { e('f'); } } } catch(A1 $x){ e('A'); yield 2; } })(); foreach($g as $v){ e($v); } return 'E'; });
t(17,function(){ $g=(function(){ try { try { throw new A1('a'); } finally { try { yield 1; } finally { e('f'); } } } catch(B1 $x){ e('B'); yield 2; } })(); try { e($g->current()); $g->throw(new B1('b')); } catch(Exception $x){ e(get_class($x)); } return 'E'; });
t(18,function(){ try { try { throw new A1('a'); } finally { try { throw new B1('b'); } catch(B1 $x){ try { return 'R'; } finally { e('1'); throw new C1('c'); } } } } catch(C1 $x){ e('C'.($x->getPrevious()?get_class($x->getPrevious()):'-')); } return 'E'; });
t(19,function(){ try { try { return 'R'; } finally { try { throw new A1('a'); } finally { try { throw new B1('b'); } catch(B1 $x){ e('b'); } } } } catch(A1 $x){ e('A'); } return 'E'; });
t(20,function(){ try { try { return 'R1'; } finally { try { return 'R2'; } finally { try { throw new B1('b'); } catch(B1 $x){ e('b'); } } } } finally { e('F'); } });
t(21,function(){ for($i=0;$i<3;$i++){ try { try { if($i==1) throw new A1('a'); continue; } finally { try { if($i==1) return 'R'; } finally { e('f'.$i); if($i==1){ try { throw new B1('b'); } catch(B1 $x){ e('c'); } } } } } finally { e('g'); } } return 'E'; });
t(22,function(){ try { throw new A1('a'); } finally { $f=function(){ try { return 'r'; } finally { e('i'); } }; e($f()); } });
t(23,function(){ try { throw new A1('a'); } finally { foreach(g([1,2]) as $v){ try { if($v==1) continue; return 'R'; } finally { e('f'.$v); } } } });
t(24,function(){ try { throw new A1('a'); } finally { try { foreach([1,2] as $v){ try { return 'R'; } finally { e('f'); throw new B1('b'); } } } catch(B1 $x){ e('c'); } } });
t(25,function(){ try { try { throw new A1('a'); } finally { try { foreach([1,2] as $v){ try { return 'R'; } finally { e('f'); throw new B1('b'); } } } catch(B1 $x){ e('c'); } } } catch(A1 $x){ e('A'); } return 'E'; });
