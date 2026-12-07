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
t(1,function(){ try { foreach(new RI([1,2],'i') as $b){ thr(); } } catch(LogicException $x){ e('C'); } e('a'); return 'E'; });
t(4,function(){ foreach([1,2] as $a){ try { $v=new RD('v'.$a); foreach(new DI([1,2],'i') as $b){ $v=null; thr(); } } catch(LogicException $x){ e('C'); } } e('a'); return 'E'; });
t(5,function(){ try { foreach(new GI([1,2],'i') as $b){ thr(); } } catch(LogicException $x){ e('C'); } e('a'); return 'E'; });
t(7,function(){ $gen=(function(){ try { foreach(new RI([1,2],'i') as $b){ yield $b; thr(); } } catch(LogicException $x){ e('C'); yield 9; } e('z'); })(); foreach($gen as $v){ e($v); } e('a'); return 'E'; });
t(8,function(){ $gen=(function(){ foreach([1,2] as $a){ try { foreach(new DI([1,2],'i'.$a) as $b){ yield $b; thr(); } } catch(LogicException $x){ e('C'); } } })(); foreach($gen as $v){ e($v); } e('a'); return 'E'; });
t(9,function(){ $gen=(function(){ foreach([1,2] as $a){ try { foreach(new DI([1,2],'i'.$a) as $b){ $r=yield $b; } } catch(LogicException $x){ e('C'); } finally { e('F'); } } })(); e($gen->current()); e($gen->throw(new LogicException('t'))); e($gen->current()); $gen->next(); e((int)$gen->valid()); e('a'); return 'E'; });
t(10,function(){ $gen=(function(){ try { foreach(new DI([1,2],'o') as $a){ yield from (function(){ foreach(new DI([1,2],'i') as $b){ yield $b; thr(); } })(); } } catch(LogicException $x){ e('C'); } })(); foreach($gen as $v){ e($v); } e('a'); return 'E'; });
t(11,function(){ $h=set_error_handler(function($n,$s){ e('[h]'); throw new RuntimeException('h'); }); try { foreach([1,2] as $a){ try { foreach(new DI([1,2],'i') as $b){ $q=$undef; thr(); } } catch(RuntimeException $x){ e('C'); } } } finally { restore_error_handler(); } e('a'); return 'E'; });
class WD { function __destruct(){ e('<W'); $x=$nope; e('>'); } }
class WI extends DI { function __destruct(){ e('<WI'); $x=$nope; $y=[] + [1]; e('>'); } }
t(12,function(){ try { foreach(new WI([1,2],'i') as $b){ thr(); } } catch(LogicException $x){ e('C'); } e('a'); return 'E'; });
t(13,function(){ set_error_handler(function($n,$s){ e('[h]'); throw new RuntimeException('h'); }); try { try { foreach(new WI([1,2],'i') as $b){ thr(); } } catch(LogicException $x){ e('C'); } catch(RuntimeException $x){ e('R'); } e('a'); } finally { restore_error_handler(); } return 'E'; });
t(14,function(){ foreach([1,2] as $a){ try { foreach(new WI([1,2],'i') as $b){ thr(); } } catch(LogicException $x){ e('C'); } } e('a'); return 'E'; });
t(15,function(){ $o=new DI([1,2],'held'); try { foreach($o as $b){ thr(); } } catch(LogicException $x){ e('C'); } e('a'); $o=null; e('b'); return 'E'; });
t(16,function(){ $o=new DI([1,2],'held'); try { foreach($o as $b){ foreach($o as $c){ thr(); } } } catch(LogicException $x){ e('C'); } e('a'); $o=null; e('b'); return 'E'; });
t(17,function(){ $a=[new D('e1'),new D('e2')]; try { foreach($a as $b){ $a=null; thr(); } } catch(LogicException $x){ e('C'); } e('a'); $b=null; e('b'); return 'E'; });
t(18,function(){ $a=[new D('e1'),new D('e2')]; try { foreach($a as &$b){ $a=null; thr(); } } catch(LogicException $x){ e('C'); } e('a'); unset($b); e('b'); return 'E'; });
t(19,function(){ try { foreach([new D('e1'),new D('e2')] as $k=>$b){ $b=null; thr(); } } catch(LogicException $x){ e('C'); } e('a'); return 'E'; });
t(20,function(){ try { foreach((function(){ $l=new D('gl'); try { yield 1; yield 2; } finally { e('gf'); } })() as $b){ thr(); } } catch(LogicException $x){ e('C'); } e('a'); return 'E'; });
t(21,function(){ foreach([1,2] as $a){ try { foreach((function(){ $l=new D('gl'); yield 1; yield 2; })() as $b){ thr(); } } catch(LogicException $x){ e('C'); } } e('a'); return 'E'; });
t(22,function(){ try { foreach(new ArrayObject([new D('ao')]) as $b){ $b=null; thr(); } } catch(LogicException $x){ e('C'); } e('a'); return 'E'; });
t(23,function(){ try { foreach(new DI([1],'o') as $a){ foreach(new DI([1],'m') as $b){ foreach(new DI([1],'i') as $c){ thr(); } } } } catch(LogicException $x){ e('C'); } e('a'); return 'E'; });
t(24,function(){ try { foreach(new DI([1],'o') as $a){ try { foreach(new DI([1],'m') as $b){ foreach(new DI([1],'i') as $c){ thr(); } } } finally { e('F'); } } } catch(LogicException $x){ e('C'); } e('a'); return 'E'; });
t(25,function(){ try { foreach(new DI([1],'o') as $a){ try { foreach(new DI([1],'m') as $b){ try { foreach(new DI([1],'i') as $c){ thr(); } } finally { e('f'); } } } finally { e('F'); } } } catch(LogicException $x){ e('C'); } e('a'); return 'E'; });
t(26,function(){ $s=new SplObjectStorage; $s[new D('k')]=1; try { foreach($s as $b){ $s=null; $b=null; thr(); } } catch(LogicException $x){ e('C'); } e('a'); return 'E'; });
