<?php
function ch($e){ $s=''; for($p=$e; $p; $p=$p->getPrevious()) $s.=get_class($p).':'.$p->getMessage().'>'; return $s; }
class XE extends LogicException {}
class D { public $n; public $h; function __construct($n,$h=null){ $this->n=$n; $this->h=$h; } function __destruct(){ echo '~',$this->n; } }
function thr($m){ throw new XE($m); }
function t($n,$f){ echo "\n#$n "; try { $r=$f(); if($r instanceof Generator){ foreach($r as $k=>$v){ echo '<',is_object($v)?'o':$v,'>'; } $r=$r->getReturn(); } echo '|',is_object($r)?($r instanceof Throwable?ch($r):'obj'):(is_array($r)?json_encode($r):var_export($r,true)); } catch(Throwable $e){ echo '|T ',ch($e); } unset($e,$r,$k,$v); echo ' ;'; }

t(1,function(){ foreach([new D('1')] as $v){ foreach([new D('2')] as $w){ goto o; } } o: echo 'L'; return 1; });
t(2,function(){ foreach([new D('1')] as $v){ try { foreach([new D('2')] as $w){ goto o; } } finally { echo 'f'; } } o: echo 'L'; return 1; });
t(3,function(){ $n=0; a: foreach([1,2,3] as $v){ $n++; if($n<3) goto a; } return $n; });
t(4,function(){ $o=[]; foreach([1,2] as $v){ switch($v){ case 1: foreach([7,8] as $w){ if($w==8) continue 3; $o[]=$w; } case 2: $o[]='two'; break; } } return $o; });
t(5,function(){ $o=[]; foreach([1,2] as $a){ foreach([3,4] as $b){ try { try { if($b==4) continue 2; } finally { $o[]="i$a$b"; } } finally { $o[]="o$a$b"; } } } return $o; });
t(6,function(){ $o=[]; foreach([1,2] as $a){ try { foreach([3,4] as $b){ try { break 2; } finally { $o[]='i'; } } } finally { $o[]='o'; } } return $o; });
t(7,function(){ $o=[]; $a=[1,2,3]; foreach($a as &$r){ try { if($r==2) continue; $r*=10; } finally { $o[]=$r; } } unset($r); return [$o,$a]; });
t(8,function(){ $o=[]; foreach([[1,2],[3,4]] as [$x,$y]){ try { if($x==1) continue; $o[]=$y; } finally { $o[]='f'; } } return $o; });
t(9,function(){ $g=(function(){ foreach([1,2,3] as $v){ try { yield $v; } finally { echo 'gf',$v; } } })(); foreach($g as $v){ if($v==2) break; } echo '/'; $g=null; return 'n'; });
t(10,function(){ $o=[]; foreach([1,2] as $v){ try { thr('a'); } catch(XE $e){ foreach([5,6] as $w){ try { thr('b'); } catch(XE $e2){ $o[]=$v.$w; continue 2; } } } } return $o; });
t(11,function(){ $o=[]; foreach([1,2,3] as $v){ try { foreach([1,2] as $w){ if($v==2) thr('x'); $o[]="$v$w"; } } catch(XE $e){ $o[]='c'; } } return $o; });
t(12,function(){ $o=[]; foreach(new ArrayIterator([1,2,3]) as $v){ try { foreach(new ArrayIterator([1,2]) as $w){ if($v==2) thr('x'); $o[]="$v$w"; } } catch(XE $e){ $o[]='c'; } finally { $o[]='f'; } } return $o; });
t(13,function(){ $o=[]; $i=0; do { $i++; foreach([1,2] as $v){ try { if($v==1) continue 2; } finally { $o[]=$i.$v; } } } while($i<2); return $o; });
t(14,function(){ $o=[]; for($i=0;$i<2;$i++){ foreach([new D("a$i")] as $v){ try { continue 2; } finally { $o[]=$i; } } } return $o; });
t(15,function(){ foreach([new D('1')] as $v){ foreach([new D('2')] as $w){ try { return 'r'; } finally { echo 'f'; } } } });
t(16,function(){ foreach([new D('1')] as $v){ unset($v); foreach([new D('2')] as $w){ unset($w); try { return 'r'; } finally { echo 'f'; } } } });
t(17,function(){ foreach([new D('1')] as $v){ unset($v); foreach([new D('2')] as $w){ unset($w); break 2; } } echo 'L'; return 1; });
t(18,function(){ foreach([new D('1')] as $v){ unset($v); foreach([new D('2')] as $w){ unset($w); goto o; } } o: echo 'L'; return 1; });
t(19,function(){ try { foreach([new D('1')] as $v){ unset($v); foreach([new D('2')] as $w){ unset($w); thr('a'); } } } catch(XE $e){ echo 'c'; } echo 'L'; return 1; });
t(20,function(){ $r=[]; foreach([1,2] as $v){ try { if($v==1) goto nx; $r[]='b'; } finally { $r[]='f'.$v; } nx: $r[]='n'.$v; } return $r; });
echo "\n#21 end\n";
