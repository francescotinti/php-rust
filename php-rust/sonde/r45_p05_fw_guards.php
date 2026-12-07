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
class Lock { static $held=[]; function __construct(public $n){ self::$held[$n]=1; e('+'.$n); } function __destruct(){ unset(self::$held[$this->n]); e('-'.$this->n); } function run($f){ return $f(); } static function acquire($n){ return new Lock($n); } }
class Tx { public $st='open'; function __construct(public $db){ e('B'); } function commit(){ $this->st='c'; e('K'); } function __destruct(){ if($this->st==='open'){ e('RB'); } } function exec($v){ if($v==='bad') throw new RuntimeException('bad'); e('x'.$v); return $this; } }
class Db { function begin(){ return new Tx($this); } function each($rows,$f){ foreach($rows as $r){ $f($r); } } }
class Ob { function __construct(){ ob_start(); } function __destruct(){ e('ob['.ob_get_clean().']'); } }
t(1,function(){ foreach(['a','b'] as $n){ try { Lock::acquire($n)->run(fn()=>thr()); } catch(LogicException $x){ e('C'.count(Lock::$held)); } } return count(Lock::$held); });
t(2,function(){ $db=new Db; foreach(['1','bad','3'] as $v){ try { $db->begin()->exec($v)->commit(); } catch(RuntimeException $x){ e('C'); } } return 'E'; });
t(3,function(){ $db=new Db; try { foreach(['1','bad','3'] as $v){ $tx=$db->begin(); $tx->exec($v); $tx->commit(); } } catch(RuntimeException $x){ e('C'); } $tx=null; return 'E'; });
t(4,function(){ $db=new Db; foreach(['1','bad','3'] as $v){ try { $tx=$db->begin(); try { $tx->exec($v); $tx->commit(); } finally { $tx=null; e('F'); } } catch(RuntimeException $x){ e('C'); } } return 'E'; });
t(5,function(){ foreach([1,2] as $i){ try { foreach(['a','b'] as $n){ $l=new Lock($n.$i); if($n==='b') thr(); } } catch(LogicException $x){ e('C'.count(Lock::$held)); } } $l=null; return count(Lock::$held); });
t(6,function(){ foreach([1,2] as $i){ try { foreach(['a','b'] as $n){ id(new Lock($n.$i), $n==='b'?thr():0); } } catch(LogicException $x){ e('C'.count(Lock::$held)); } } return count(Lock::$held); });
t(7,function(){ $retry=0; while($retry++<3){ try { foreach([1,2] as $step){ $g=new Lock('s'.$retry.$step); if($retry<3 && $step==2) thr(); } e('ok'); break; } catch(LogicException $x){ e('R'); continue; } finally { e('F'); } } $g=null; return count(Lock::$held); });
t(8,function(){ foreach([1,2] as $i){ try { $o=new Ob; echo "in$i"; foreach([1] as $j){ thr(); } } catch(LogicException $x){ $o=null; e('C'); } } return 'E'; });
t(9,function(){ foreach([1,2] as $i){ try { foreach([1] as $j){ $o=new Ob; echo "in$i"; (new D('t'.$i))->m(thr()); } } catch(LogicException $x){ $o=null; e('C'); } } return 'E'; });
t(10,function(){ $pipeline=array_reduce([fn($n)=>fn($v)=>$n($v.'a'), fn($n)=>fn($v)=>id(new Lock('p'),$n($v.'b'))], fn($c,$p)=>$p($c), fn($v)=>thr($v)); foreach([1,2] as $i){ try { $pipeline('s'); } catch(LogicException $x){ e('C'.$x->getMessage().count(Lock::$held)); } } return 'E'; });
t(11,function(){ $col=new ArrayObject(['a','b','c']); try { foreach($col as $k=>$v){ foreach($col as $k2=>$v2){ if($v2==='b') Lock::acquire($v.$v2)->run(fn()=>thr()); } } } catch(LogicException $x){ e('C'.count(Lock::$held)); } return count(Lock::$held); });
t(12,function(){ $ev=['a'=>[fn()=>e('h1'), fn()=>thr(), fn()=>e('h3')]]; foreach($ev as $name=>$hs){ foreach($hs as $h){ try { id(new D('ctx'), $h()); } catch(LogicException $x){ e('C'); } } } return 'E'; });
t(13,function(){ $f=function($rows){ foreach($rows as $r){ try { yield id(new D('row'.$r), $r==2?thr():$r); } catch(LogicException $x){ e('C'); yield -1; } } }; foreach($f([1,2,3]) as $v){ e($v); } return 'E'; });
t(14,function(){ try { foreach([1,2] as $i){ sprintf('%s%s', new class { function __toString(){ return 's'; } function __destruct(){ e('~s'); } }, thr()); } } catch(LogicException $x){ e('C'); } e('a'); return 'E'; });
t(15,function(){ try { foreach([1,2] as $i){ $r = (new Lock('t'))->run(function(){ foreach([1,2] as $j){ try { thr(); } finally { e('f'); } } }); } } catch(LogicException $x){ e('C'.count(Lock::$held)); } return count(Lock::$held); });
t(16,function(){ $items=[1,2,3]; $done=[]; foreach($items as $it){ try { $done[]=id($it, new Lock('i'.$it), $it==2?thr():0); } catch(LogicException $x){ e('C'.count(Lock::$held)); continue; } finally { e('F'.count(Lock::$held)); } } return implode(',',$done).'/'.count(Lock::$held); });
t(17,function(){ foreach([1,2] as $it){ try { try { (new Lock('n'.$it))->run(fn()=>thr()); } finally { e('F'.count(Lock::$held)); } } catch(LogicException $x){ e('C'.count(Lock::$held)); } } return count(Lock::$held); });
t(18,function(){ foreach([1,2] as $it){ try { $x=[ 'k'=>new Lock('arr'.$it), 'v'=>thr() ]; } catch(LogicException $x){ e('C'.count(Lock::$held)); } } return count(Lock::$held); });
t(19,function(){ foreach([1,2] as $it){ try { $s = "a" . new class { function __construct(){ e('+'); } function __toString(){ return 's'; } function __destruct(){ e('-'); } } . thr(); } catch(LogicException $x){ e('C'); } } return 'E'; });
t(20,function(){ foreach([1,2] as $it){ try { $r = Lock::acquire('q'.$it)->run(fn()=>1) + thr(); } catch(LogicException $x){ e('C'.count(Lock::$held)); } } return count(Lock::$held); });
t(21,function(){ $i=0; do { try { (new Lock('w'.$i))->run(fn()=>thr()); } catch(LogicException $x){ e('C'.count(Lock::$held)); } } while(++$i<2); return count(Lock::$held); });
t(22,function(){ for($i=0;$i<2;$i++){ try { (new Lock('f'.$i))->run(fn()=>thr()); } catch(LogicException $x){ e('C'.count(Lock::$held)); } } return count(Lock::$held); });
t(23,function(){ foreach([1,2] as $it){ (function() use($it){ try { (new Lock('c'.$it))->run(fn()=>thr()); } catch(LogicException $x){ e('C'.count(Lock::$held)); } })(); } return count(Lock::$held); });
t(24,function(){ try { foreach([1,2] as $it){ (function() use($it){ (new Lock('c'.$it))->run(fn()=>thr()); })(); } } catch(LogicException $x){ e('C'.count(Lock::$held)); } return count(Lock::$held); });
t(25,function(){ try { array_map(function($it){ (new Lock('m'.$it))->run(fn()=>thr()); }, [1,2]); } catch(LogicException $x){ e('C'.count(Lock::$held)); } return count(Lock::$held); });
