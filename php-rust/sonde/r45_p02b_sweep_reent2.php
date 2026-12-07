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
class RD { function __construct(public $t){} function __destruct(){ e('<'.$this->t); try { foreach(new DI([1,2],'r'.$this->t) as $q){ foreach([1,2] as $z){ throw new RuntimeException('in'); } } } catch(RuntimeException $x){ e('c'); } finally { e('f'); } e('>'); } }
class RI extends DI { function __destruct(){ e('<R'); try { foreach([1,2] as $q){ throw new RuntimeException('in'); } } catch(RuntimeException $x){ e('c'); } e('>'); } }
class GD { function __destruct(){ e('<G'); foreach(g([1,2]) as $v){ e($v); } e('>'); } }
class GI extends DI { function __destruct(){ e('<GI'); foreach((function(){ try { yield 1; yield 2; } finally { e('gf'); } })() as $v){ e($v); break; } e('>'); } }
t(2,function(){ foreach([1,2] as $a){ try { foreach(new RI([1,2],'i') as $b){ thr(); } } catch(LogicException $x){ e('C'); } } e('a'); return 'E'; });
t(6,function(){ foreach([1,2] as $a){ try { foreach(new GI([1,2],'i') as $b){ foreach(new RI([3],'j') as $c){ thr(); } } } catch(LogicException $x){ e('C'); } } e('a'); return 'E'; });
class WD { function __destruct(){ e('<W'); $x=$nope; e('>'); } }
class WI extends DI { function __destruct(){ e('<WI'); $x=$nope; $y=[] + [1]; e('>'); } }
