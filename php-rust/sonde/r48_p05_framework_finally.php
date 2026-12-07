<?php
function ch($e){ $s=''; for($p=$e; $p; $p=$p->getPrevious()) $s.=get_class($p).':'.$p->getMessage().'>'; return $s; }
class XE extends LogicException {}
class D { public $n; public $h; function __construct($n,$h=null){ $this->n=$n; $this->h=$h; } function __destruct(){ echo '~',$this->n; } }
function thr($m){ throw new XE($m); }
function t($n,$f){ echo "\n#$n "; try { $r=$f(); if($r instanceof Generator){ foreach($r as $k=>$v){ echo '<',is_object($v)?'o':$v,'>'; } $r=$r->getReturn(); } echo '|',is_object($r)?($r instanceof Throwable?ch($r):'obj'):(is_array($r)?json_encode($r):var_export($r,true)); } catch(Throwable $e){ echo '|T ',ch($e); } unset($e,$r,$k,$v); echo ' ;'; }

class Conn { public $log=[]; public $depth=0; function begin(){ $this->depth++; $this->log[]='B'; } function commit(){ $this->depth--; $this->log[]='C'; } function rollback(){ $this->depth--; $this->log[]='R'; }
  function tx(callable $f){ $this->begin(); try { $r=$f($this); $this->commit(); return $r; } catch(Throwable $e){ $this->rollback(); throw $e; } finally { $this->log[]='F'; } }
  function retry($n, callable $f){ $a=0; while(true){ try { return $this->tx($f); } catch(XE $e){ if(++$a>=$n) throw $e; $this->log[]='retry'; continue; } finally { $this->log[]='A'.$a; } } } }
class Guard { static $held=[]; function __construct(public $k){ self::$held[$k]=1; echo '+',$k; } function __destruct(){ unset(self::$held[$this->k]); echo '-',$this->k; } }
function locked($k, $f){ $g=new Guard($k); try { return $f(); } finally { echo 'u',$k; } }
function ob($f){ ob_start(); try { $f(); return ob_get_contents(); } finally { ob_end_clean(); } }
t(1,function(){ $c=new Conn; $r=$c->tx(fn()=>5); return [$r,$c->log,$c->depth]; });
t(2,function(){ $c=new Conn; try { $c->tx(fn()=>thr('x')); } catch(XE $e){ return [ch($e),$c->log,$c->depth]; } });
t(3,function(){ $c=new Conn; $n=0; $r=$c->retry(3,function() use(&$n){ if(++$n<3) thr('t'.$n); return 'ok'; }); return [$r,$c->log]; });
t(4,function(){ $c=new Conn; try { $c->retry(2,fn()=>thr('z')); } catch(XE $e){ return [ch($e),$c->log]; } });
t(5,function(){ $c=new Conn; return [$c->tx(fn($c)=>$c->tx(fn($c)=>$c->tx(fn()=>'deep'))), implode('',$c->log)]; });
t(6,function(){ $c=new Conn; try { $c->tx(fn($c)=>$c->tx(fn($c)=>$c->tx(fn()=>thr('deep')))); } catch(XE $e){ return [ch($e), implode('',$c->log)]; } });
t(7,function(){ return locked('a', fn()=>locked('b', fn()=>'v')); });
t(8,function(){ try { locked('a', fn()=>locked('b', fn()=>thr('v'))); } catch(XE $e){ echo 'c'; } return array_keys(Guard::$held); });
t(9,function(){ foreach(['a','b','c'] as $k){ try { locked($k, function() use($k){ if($k=='b') thr('b'); return $k; }); } catch(XE $e){ echo 'c'; continue; } finally { echo 'i'; } } return array_keys(Guard::$held); });
t(10,function(){ return ob(function(){ echo 'in'; }); });
t(11,function(){ try { ob(function(){ echo 'in'; thr('o'); }); } catch(XE $e){ return [ob_get_level()<3, ch($e)]; } });
t(12,function(){ $res=[]; foreach([1,2,3] as $i){ $g=new Guard('g'.$i); try { if($i==2) continue; $res[]=$i; } finally { $res[]='f'.$i; } } return $res; });
t(13,function(){ $out=[]; foreach([[1,2],[3,4]] as $row){ foreach($row as $x){ try { if($x==2) continue 2; if($x==4) break 2; $out[]=$x; } finally { $out[]='f'; } } } return $out; });
t(14,function(){ $f=function(){ foreach([new Guard('i1'), new Guard('i2')] as $g){ try { return $g->k; } finally { echo 'F'; } } }; $r=$f(); echo '/'; return $r; });
t(15,function(){ $f=function(){ $fh=new Guard('fh'); try { foreach([1,2] as $l){ if($l==2) return 'early'; } } finally { echo 'close'; } }; $r=$f(); echo '/'; return $r; });
t(16,function(){ $stack=[]; $run=function($mw, $i) use(&$run,&$stack){ if(!isset($mw[$i])) return 'core'; try { $stack[]='in'.$i; return $mw[$i]($run($mw,$i+1)); } finally { $stack[]='out'.$i; } }; return [$run([fn($x)=>$x.'A', fn($x)=>$x.'B'],0), $stack]; });
t(17,function(){ $ev=[]; $d=function($n) use(&$ev){ try { try { if($n==1) thr('l1'); $ev[]='ok'.$n; } catch(XE $e){ $ev[]='err'; throw new RuntimeException('wrap', 0, $e); } finally { $ev[]='fin'.$n; } } catch(RuntimeException $e){ $ev[]=ch($e); } }; $d(0); $d(1); return $ev; });
t(18,function(){ $g=(function(){ $c=new Guard('cur'); try { foreach([1,2,3] as $r){ yield $r; } } finally { echo 'closed'; } })(); foreach($g as $r){ echo $r; } return 'n'; });
t(19,function(){ $p=function(){ try { return yield 1; } finally { echo 'pf'; } }; $g=$p(); $g->current(); $g->send('S'); return $g->getReturn(); });
t(20,function(){ function_exists('zz'); $r=[]; for($i=0;$i<4;$i++){ try { try { if($i%2) thr('o'.$i); $r[]=$i; } finally { $r[]='f'; if($i==3) return $r; } } catch(XE $e){ $r[]='c'; } } return $r; });
t(21,function(){ $h=fopen('php://memory','w+'); try { fwrite($h,'abc'); rewind($h); return fread($h,10); } finally { fclose($h); echo is_resource($h)?'open':'closed'; } });
t(22,function(){ $a=new ArrayObject([3,1,2]); $o=[]; try { foreach($a as $k=>$v){ try { if($v==1) continue; $o[]=$v; } finally { $o[]='f'; } } } finally { $o[]='F'; } return $o; });
echo "\n#23 end\n";
