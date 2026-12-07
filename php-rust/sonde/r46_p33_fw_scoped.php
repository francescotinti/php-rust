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

class Lock { static $held=[]; function __construct(public $n){ self::$held[$n]=1; e('+'.$n); } function __destruct(){ unset(self::$held[$this->n]); e('-'.$this->n); } function run($f){ return $f($this); } }
class Tx { public $st='open'; function __construct(public $n='t'){ e('B'); } function commit(){ $this->st='c'; e('K'); return $this; } function rollback(){ $this->st='r'; e('R'); } function __destruct(){ if($this->st==='open'){ e('RB!'); } } function exec($v){ if($v==='bad') throw new RuntimeException('bad'); e('x'.$v); return $this; } }
class Pool { public $free=[]; function get(){ return array_pop($this->free) ?? new Tx('p'); } function put($c){ $this->free[]=$c; } function with($f){ $c=$this->get(); try { return $f($c); } finally { $this->put($c); } } }
class Span { static $depth=0; function __construct(public $n){ self::$depth++; e('<'.$n); } function __destruct(){ self::$depth--; e($this->n.'>'); } }
class Buf { function __construct(){ ob_start(); } function __destruct(){ e('ob['.ob_get_clean().']'); } }
function retry($n,$f){ for($i=1;$i<=$n;$i++){ try { return $f($i); } catch(RuntimeException $x){ e('r'.$i); if($i===$n) throw $x; continue; } finally { e('f'); } } }
t(1,function(){ foreach(['a','b'] as $n){ try { (new Lock($n))->run(function($l){ $s=new Span('s'); thr(); }); } catch(LogicException $x){ e('C'.count(Lock::$held).Span::$depth); } } return count(Lock::$held); });
t(2,function(){ $p=new Pool; foreach(['1','bad','3'] as $v){ try { $p->with(fn($c)=>$c->exec($v)->commit()); } catch(RuntimeException $x){ e('C'); } } return count($p->free); });
t(3,function(){ return retry(3,function($i){ $l=new Lock('L'.$i); $s=new Span('s'.$i); if($i<3) throw new RuntimeException('again'); return 'ok'.count(Lock::$held); }); });
t(4,function(){ return retry(2,function($i){ $l=new Lock('L'.$i); throw new RuntimeException('again'); }); });
t(5,function(){ $out=[]; foreach([[1,2],[3,'bad'],[5]] as $batch){ $tx=new Tx; try { foreach($batch as $v){ $s=new Span('q'); $tx->exec((string)$v); } $tx->commit(); } catch(RuntimeException $x){ $tx->rollback(); e('C'); continue; } finally { e('f'); $tx=null; } $out[]=count($batch); } return implode(',',$out); });
t(6,function(){ foreach([1,2] as $i){ $b=new Buf; try { echo 'in',$i; if($i==1) thr(); } catch(LogicException $x){ e('C'); } $b=null; e('|'); } return 'E'; });
t(7,function(){ try { foreach([1,2] as $i){ $b=new Buf; echo 'in',$i; (new Span('sp'))->n . thr(); } } catch(LogicException $x){ e('C'); } e('a'); $b=null; return 'E'; });
t(8,function(){ $gen=(function(){ $l=new Lock('g'); try { foreach([1,2,3] as $v){ $s=new Span('y'.$v); yield $v; } } finally { e('GF'); } })(); try { foreach($gen as $v){ if($v==2) thr(); } } catch(LogicException $x){ e('C'.count(Lock::$held)); } $gen=null; e('n'.count(Lock::$held)); return 'E'; });
t(9,function(){ $stack=[]; try { foreach(['a','b','c'] as $n){ $stack[]=new Span($n); if($n==='c') thr(); } } catch(LogicException $x){ e('C'); while($stack){ array_pop($stack); } e('p'); } return Span::$depth; });
t(10,function(){ $h=fopen('php://memory','w+'); try { foreach([1,2] as $i){ fwrite($h,(new Span('w'.$i))->n); if($i==2) thr(); } } catch(LogicException $x){ e('C'); } finally { rewind($h); e(stream_get_contents($h)); fclose($h); } return 'E'; });
t(11,function(){ $r=[]; foreach(['a'=>1,'b'=>0,'c'=>2] as $k=>$d){ try { $s=new Span($k); $r[$k]=intdiv(10,$d); } catch(DivisionByZeroError $x){ $r[$k]='inf'; continue; } finally { $s=null; e(';'); } e('ok'); } return json_encode($r); });
t(12,function(){ $evs=[]; $disp=function($ls,$ev) use(&$evs){ foreach($ls as $l){ try { $evs[]=$l($ev); } catch(DomainException $x){ $evs[]='stop'; break; } } }; $disp([fn($e)=>$e.'1', function($e){ $g=new Span('L'); throw new DomainException('s'); }, fn($e)=>$e.'3'],'e'); return implode(',',$evs).Span::$depth; });
t(13,function(){ $mw=array_reduce(array_reverse([function($rq,$nx){ $s=new Span('m1'); try { return $nx($rq.'1'); } finally { e('f1'); } }, function($rq,$nx){ $s=new Span('m2'); try { return $nx($rq.'2'); } catch(LogicException $x){ e('c2'); return 'err'; } }]), fn($nx,$m)=>fn($rq)=>$m($rq,$nx), function($rq){ $s=new Span('core'); thr(); }); return $mw('r'); });
t(14,function(){ $c=new ArrayObject(['a'=>new Span('A'),'b'=>new Span('B')]); try { foreach($c as $k=>$v){ foreach($c as $k2=>$v2){ if($k2==='b') thr(); } } } catch(LogicException $x){ e('C'); } $c=null; e('n'); $v=$v2=null; e('m'); return Span::$depth; });
t(15,function(){ $tx=new Tx; try { try { foreach([1,'bad'] as $v){ $tx->exec((string)$v); } $tx->commit(); } finally { e('f1'); if($tx->st==='open'){ $tx->rollback(); } } } catch(RuntimeException $x){ e('C'); } return $tx->st; });
t(16,function(){ $f=function(){ $a=new Span('a'); try { $b=new Span('b'); return (new Span('r'))->n; } finally { e('f'); } }; $v=$f(); e('|'); return $v.Span::$depth; });
t(17,function(){ $f=function(){ foreach([new Span('e1'), new Span('e2')] as $sp){ try { return $sp->n; } finally { e('f'); } } }; $v=$f(); e('|'); return $v.Span::$depth; });
t(18,function(){ $f=function(){ foreach(g([1,2]) as $v){ $s=new Span('s'.$v); try { if($v==1) continue; return 'r'.$v; } finally { e('f'); } } }; $v=$f(); e('|'); return $v.Span::$depth; });
echo "#19 end\n";
