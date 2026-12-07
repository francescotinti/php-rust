<?php
function ch($e){ $s=''; for($p=$e; $p; $p=$p->getPrevious()) $s.=get_class($p).':'.$p->getMessage().'>'; return $s; }
function t($n,$f){ echo "#$n "; try { $r=$f(); echo '|',is_object($r)?ch($r):(is_array($r)?json_encode($r):$r); } catch(Throwable $e){ echo '|T ',ch($e); } unset($e,$r); echo "\n"; }
class XE extends LogicException {}

t(1,function(){ try { try { throw new XE('a'); } finally { return 1; } } finally { throw new XE('b'); } });
t(2,function(){ try { try { try { throw new XE('a'); } finally { return 1; } } finally { throw new XE('b'); } } catch(XE $q){ return ch($q); } });
t(3,function(){ try { try { throw new XE('a'); } finally { return 1; } } finally { intdiv(1,0); } });
echo "#4 end\n";
