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
class TI extends DI { function __construct($a,$t,public $mode='x'){ parent::__construct($a,$t); } function __destruct(){ e('~T'); if($this->mode==='thr') throw new DomainException('dT'); if($this->mode==='loop'){ foreach([1,2] as $q){ try { continue; } finally { e('q'); } } } if($this->mode==='goto'){ foreach([1,2] as $q){ try { goto X; } finally { e('q'); } } X: e('x'); } } }
foreach(['x','thr','loop','goto'] as $i=>$m){ $b=$i*10;
t($b+1,function() use($m){ foreach(new DI([1,2],'o') as $a){ foreach(new TI([1,2],'i',$m) as $c){ try { break 2; } finally { e('F'); } } } e('a'); return 'E'; });
t($b+2,function() use($m){ try { foreach(new DI([1,2],'o') as $a){ foreach(new TI([1,2],'i',$m) as $c){ try { break 2; } finally { e('F'); } } } e('a'); } catch(DomainException $x){ e('X'); } return 'E'; });
t($b+3,function() use($m){ foreach(new DI([1,2],'o') as $a){ try { foreach(new TI([1,2],'i',$m) as $c){ goto L; } L: e('l'); } catch(DomainException $x){ e('X'); } finally { e('G'); } } e('a'); return 'E'; });
t($b+4,function() use($m){ try { foreach(new TI([1,2],'o',$m) as $a){ foreach(new DI([1,2],'i') as $c){ try { return 'R'; } finally { e('F'); } } } } catch(DomainException $x){ e('X'); } finally { e('G'); } return 'E'; });
t($b+5,function() use($m){ foreach([1,2] as $z){ try { foreach(new TI([1,2],'o',$m) as $a){ foreach(new DI([1,2],'i') as $c){ try { continue 3; } finally { e('F'); } } } } catch(DomainException $x){ e('X'); } finally { e('G'); } } return 'E'; });
t($b+6,function() use($m){ foreach([1,2] as $z){ try { foreach(new TI([1,2],'o',$m) as $a){ foreach(new DI([1,2],'i') as $c){ goto L; } } } catch(DomainException $x){ e('X'); } finally { e('G'); } } L: e('l'); return 'E'; });
t($b+7,function() use($m){ try { foreach(new TI([1,2],'o',$m) as $a){ try { foreach(new TI([1,2],'i',$m) as $c){ try { goto L; } finally { e('F'); } } } finally { e('G'); } } L: e('l'); } catch(DomainException $x){ e('X'); } return 'E'; });
t($b+8,function() use($m){ $n=0; A: $n++; foreach(new TI([1,2],'o',$m) as $a){ foreach(new DI([1,2],'i'.$n) as $c){ if($n<2) goto A; break 2; } } e('a'); return 'E'; });
}
