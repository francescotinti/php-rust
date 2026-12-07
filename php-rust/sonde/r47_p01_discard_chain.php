<?php
function ch($e){ $s=''; for($p=$e; $p; $p=$p->getPrevious()) $s.=get_class($p).':'.$p->getMessage().'>'; return $s; }
function t($n,$f){ echo "#$n "; try { $r=$f(); echo '|',is_object($r)?ch($r):(is_array($r)?json_encode($r):$r); } catch(Throwable $e){ echo '|T ',ch($e); } unset($e,$r); echo "\n"; }
class XE extends LogicException {}

function fa(){ try { try { throw new XE('a'); } finally { return 1; } } finally { throw new XE('b'); } }
function fb(){ try { try { throw new XE('a'); } catch(XE $c){ throw new XE('c'); } finally { return 1; } } finally { throw new XE('b'); } }
class K { function m(){ try { try { throw new XE('a'); } finally { return $this; } } finally { throw new XE('b'); } }
 static function s(){ try { try { intdiv(1,0); } finally { return 1; } } finally { throw new XE('b'); } }
 function __get($n){ try { try { throw new XE('a'); } finally { return 1; } } finally { throw new XE('g'); } }
 function __toString(): string { try { try { throw new XE('a'); } finally { return 's'; } } finally { throw new XE('ts'); } } }
t(1,function(){ fa(); });
t(2,function(){ try { fa(); } catch(XE $q){ return [ch($q), $q->getPrevious()===null]; } });
t(3,function(){ fb(); });
t(4,function(){ (new K)->m(); });
t(5,function(){ K::s(); });
t(6,function(){ return (new K)->zz; });
t(7,function(){ return 'x'.(new K); });
t(8,function(){ array_map('fa', [1]); });
t(9,function(){ call_user_func_array('fa', []); });
t(10,function(){ $g=(function(){ yield 1; try { try { throw new XE('a'); } finally { return 1; } } finally { throw new XE('b'); } })(); foreach($g as $v){ echo $v; } });
t(11,function(){ try { try { try { throw new XE('a'); } finally { return 1; } } finally { throw new XE('b'); } } catch(XE $q){ return ch($q); } });
t(12,function(){ foreach([1,2] as $v){ try { try { try { throw new XE('a'.$v); } finally { return 1; } } finally { throw new XE('b'.$v); } } catch(XE $q){ echo ch($q),';'; } } return 'E'; });
t(13,function(){ try { try { throw new XE('a'); } finally { return 1; } } finally { try { throw new XE('b'); } finally { echo 'g'; } } });
t(14,function(){ try { try { throw new XE('a'); } finally { return 1; } } finally { intdiv(1,0); } });
t(15,function(){ try { try { try { throw new XE('a'); } finally { throw new XE('m'); } } finally { return 1; } } finally { throw new XE('b'); } });
t(16,function(){ try { try { try { throw new XE('a'); } finally { return 1; } } finally { echo 'f'; } } finally { throw new XE('b'); } });
t(17,function(){ try { try { throw new XE('a'); } finally { foreach([1] as $v){ return 1; } } } finally { throw new XE('b'); } });
t(18,function(){ try { try { throw new XE('a'); } finally { try { return 1; } finally { echo 'i'; } } } finally { throw new XE('b'); } });
t(19,function(){ try { try { throw new XE('a'); } finally { try { return 1; } finally { throw new XE('i'); } } } finally { echo 'o'; } });
t(20,function(){ try { try { throw new XE('a'); } finally { try { return 1; } finally { throw new XE('i'); } } } finally { throw new XE('b'); } });
t(21,function(){ try { try { throw new XE('a'); } finally { return 1; } } finally { try { throw new XE('b'); } catch(XE $q){ echo ch($q); } } });
t(22,function(){ try { try { throw new XE('a'); } finally { return 1; } } finally { try { throw new XE('b'); } catch(XE $q){ throw new XE('c', 0, $q); } } });
t(23,function(){ try { try { throw new XE('a'); } finally { return 1; } } finally { return 2; } });
t(24,function(){ try { try { throw new XE('a'); } finally { return 1; } } catch(XE $q){ echo 'no'; } finally { throw new XE('b'); } });
t(25,function(){ try { try { return 0; } finally { throw new XE('a'); } } finally { throw new XE('b'); } });
t(26,function(){ try { try { throw new XE('a'); } finally { echo 'f'; } } finally { throw new XE('b'); } });
t(27,function(){ $f=fn()=>fa(); try { $f(); } catch(XE $q){ return ch($q); } });
t(28,function(){ try { try { try { throw new XE('a'); } finally { return 1; } } finally { throw new XE('b'); } } finally { throw new XE('c'); } });
echo "#29 end\n";
