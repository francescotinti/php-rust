<?php
$O=''; function e($s){ global $O; $O.=$s; }
function t($n,$f){ global $O; $O=''; echo "#$n "; try { $r=$f(); } catch(Throwable $e){ $r=get_class($e).':'.$e->getMessage().($e->getPrevious()?'<'.$e->getPrevious()->getMessage():''); } unset($e); $f=null; echo $O,'|',is_scalar($r)||$r===null?var_export($r,true):gettype($r),"\n"; }
class Lock { function __construct(public $n){ e("+$n"); } function __destruct(){ e("-{$this->n}"); } }
class Tx { public $st='open'; function __construct(public $n){ e("B$n"); } function commit(){ $this->st='c'; e("C{$this->n}"); } function rollback(){ $this->st='r'; e("R{$this->n}"); } function __destruct(){ e("~{$this->n}{$this->st}"); } }
class Db { public $depth=0; function tx(callable $f){ $t=new Tx(++$this->depth); try { $r=$f($this); $t->commit(); return $r; } catch(Throwable $e){ $t->rollback(); throw $e; } finally { $this->depth--; e('f'); } }
  function retry($n, callable $f){ for($i=1;;$i++){ try { return $this->tx($f); } catch(RuntimeException $e){ if($i>=$n) throw new LogicException('gave up',0,$e); continue; } finally { e("a$i"); } } } }
function rows($n){ $l=new Lock('g'); try { for($i=0;$i<$n;$i++){ yield $i; } } finally { e('G'); } }
function ob($f){ ob_start(); try { $f(); return ob_get_contents(); } finally { ob_end_clean(); } }
t(1,fn()=>(new Db)->tx(fn($d)=>5));
t(2,fn()=>(new Db)->tx(function($d){ throw new RuntimeException('x'); }));
t(3,fn()=>(new Db)->tx(fn($d)=>$d->tx(fn($d)=>$d->depth)));
t(4,fn()=>(new Db)->tx(function($d){ try { return $d->tx(function($d){ throw new RuntimeException('in'); }); } catch(RuntimeException $e){ return 'rec'; } }));
t(5,fn()=>(new Db)->retry(3,function($d){ static $c=0; if(++$c<3) throw new RuntimeException("try$c"); return "ok$c"; }));
t(6,fn()=>(new Db)->retry(2,function($d){ throw new RuntimeException('always'); }));
t(7,function(){ $d=new Db; foreach(rows(3) as $r){ $l=new Lock("r$r"); try { $d->tx(function() use($r){ if($r==1) throw new RuntimeException('one'); }); } catch(RuntimeException $e){ e('!'); continue; } finally { e('.'); } } return 'done'; });
t(8,function(){ $d=new Db; try { foreach(rows(3) as $r){ $d->tx(function() use($r){ $l=new Lock("i$r"); if($r==1) throw new DomainException('one'); }); } } catch(DomainException $e){ e('D'); } e('s'); return 'done'; });
t(9,function(){ foreach([1,2] as $a){ try { foreach(rows(2) as $r){ new Lock("t$a$r"); if($r==1) throw new RuntimeException('q'); } } catch(RuntimeException $e){ e('c'); } } e('s'); return 1; });
t(10,fn()=>ob(function(){ echo 'out'; }));
t(11,fn()=>ob(function(){ echo 'out'; throw new RuntimeException('o'); }));
t(12,function(){ $r=[]; foreach(['a','b'] as $k){ $r[]=ob(function() use($k){ foreach([1,2] as $v){ echo $k,$v; } }); } return implode(',',$r); });
t(13,function(){ $h=fopen('php://memory','w+'); try { fwrite($h,'abc'); foreach([1,2] as $v){ if($v==2) throw new RuntimeException('w'); fwrite($h,'d'); } } catch(RuntimeException $e){ rewind($h); return stream_get_contents($h); } finally { fclose($h); e('closed'); } });
t(14,function(){ $pipeline=array_reduce(array_reverse([fn($x,$n)=>$n($x.'a'), function($x,$n){ $l=new Lock('mw'); try { return $n($x.'b'); } finally { e('m'); } }, function($x,$n){ throw new RuntimeException($x); }]), fn($next,$mw)=>fn($x)=>$mw($x,$next), fn($x)=>$x); return $pipeline('s'); });
t(15,function(){ $ev=['a'=>[fn()=>e('1'), function(){ foreach([new Lock('L')] as $q){ throw new RuntimeException('ev'); } }, fn()=>e('3')]]; foreach($ev['a'] as $l){ try { $l(); } catch(RuntimeException $x){ e('!'); } } e('s'); return 1; });
t(16,function(){ $c=new class { public $b=[]; function make($id){ if(isset($this->b[$id])) throw new LogicException("circular $id"); $this->b[$id]=new Lock($id); try { if($id==='a') return $this->make('b'); if($id==='b') return $this->make('a'); } finally { unset($this->b[$id]); e("u$id"); } } }; return $c->make('a'); });
t(17,function(){ $stack=[]; try { foreach([1,2,3] as $i){ $stack[]=new Lock("s$i"); foreach($stack as $s){ if($i==3) throw new RuntimeException('deep'); } } } catch(RuntimeException $e){ e('C'); $stack=[]; e('E'); } return 1; });
t(18,function(){ $f=function(){ $l=new Lock('fn'); try { return new Lock('ret'); } finally { e('F'); } }; $x=$f(); e('got'); $x=null; e('nul'); return 1; });
t(19,function(){ $gen=rows(5); foreach($gen as $v){ if($v==1) break; } e('brk'); $gen=null; e('nul'); return 1; });
t(20,function(){ try { try { throw new RuntimeException('a'); } finally { try { (new Db)->tx(function(){ throw new LogicException('cleanup'); }); } catch(LogicException $e){ e('swallow'); } } } catch(RuntimeException $e){ return $e->getMessage().($e->getPrevious()?'P':'-'); } });
echo "#21 end\n";
