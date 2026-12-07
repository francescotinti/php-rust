<?php
class D { function __construct(public $t){} function __destruct(){ echo '!',$this->t; } }
class XE extends LogicException { function __destruct(){ echo '^',$this->getMessage(); } }
function ch($e){ $s=''; for($p=$e; $p; $p=$p->getPrevious()) $s.=get_class($p).':'.$p->getMessage().'>'; return $s; }
function t($n,$f){ echo "#$n "; try { $r=$f(); echo '|',is_object($r)?ch($r):(is_array($r)?json_encode($r):$r); } catch(Throwable $e){ echo '|T ',ch($e); } unset($e,$r); echo "\n"; }

function gen1(){ try { yield 1; throw new XE('a'); } finally { throw new XE('b'); } }
function gen2(){ try { yield 1; yield 2; } finally { throw new XE('gf'); } }
function gen3(){ try { try { yield 1; } finally { throw new XE('i'); } } catch(XE $q){ echo 'gc:',ch($q),';'; yield 9; } }
t(1,function(){ $g=gen1(); try { foreach($g as $v){} } catch(XE $q){ return ch($q); } });
t(2,function(){ $g=gen2(); $g->current(); try { $g->throw(new XE('in')); } catch(XE $q){ return ch($q); } });
t(3,function(){ $g=gen3(); $g->current(); $r=$g->throw(new XE('in')); return $r; });
t(4,function(){ $g=gen2(); try { try { throw new XE('o'); } finally { foreach($g as $v){ echo $v; throw new XE('body'); } } } catch(XE $q){ return ch($q); } });
t(5,function(){ $g=(function(){ try { throw new XE('a'); } finally { yield 1; echo 'r'; } })(); try { foreach($g as $v){ echo $v; } } catch(XE $q){ return ch($q); } });
t(6,function(){ $g=(function(){ try { throw new XE('a'); } finally { yield 1; throw new XE('b'); } })(); try { foreach($g as $v){ echo $v; } } catch(XE $q){ return ch($q); } });
t(7,function(){ $g=(function(){ try { throw new XE('a'); } finally { try { yield 1; } finally { throw new XE('b'); } } })(); try { $g->current(); $g->throw(new XE('in')); } catch(XE $q){ return ch($q); } });
t(8,function(){ $g=(function(){ yield from (function(){ try { yield 1; throw new XE('a'); } finally { throw new XE('b'); } })(); })(); try { foreach($g as $v){} } catch(XE $q){ return ch($q); } });
t(9,function(){ try { try { throw new XE('a'); } finally { array_map(function($v){ throw new XE('cb'); }, [1]); } } catch(XE $q){ return ch($q); } });
t(10,function(){ try { try { throw new XE('a'); } finally { array_map(function($v){ intdiv(1,0); }, [1]); } } catch(Throwable $q){ return ch($q); } });
t(11,function(){ try { array_map(function($v){ try { throw new XE('a'); } finally { intdiv(1,0); } }, [1]); } catch(Throwable $q){ return ch($q); } });
t(12,function(){ try { array_map(function($v){ try { throw new XE('a'); } finally { nofn(); } }, [1]); } catch(Throwable $q){ return ch($q); } });
t(13,function(){ try { usort($a=[3,1,2], function($x,$y){ try { throw new XE('a'); } finally { return $x<=>$y; } }); return 'ok'; } catch(Throwable $q){ return ch($q); } });
t(14,function(){ $f=function(){ try { throw new XE('a'); } finally { $u=null; $u->m(); } }; try { call_user_func($f); } catch(Throwable $q){ return ch($q); } });
t(15,function(){ $f=function(int $x){ return $x; }; try { try { throw new XE('a'); } finally { $f('zz'); } } catch(Throwable $q){ return ch($q); } });
t(16,function(){ $f=function(){ try { throw new XE('a'); } finally { (function(int $x){})('zz'); } }; try { $f(); } catch(Throwable $q){ return ch($q); } });
t(17,function(){ $g=(function(){ try { throw new XE('a'); } finally { intdiv(1,0); } yield 1; })(); try { foreach($g as $v){} } catch(Throwable $q){ return ch($q); } });
t(18,function(){ $o=new class { function __toString(): string { try { throw new XE('a'); } finally { throw new XE('ts'); } } }; try { return "x$o"; } catch(Throwable $q){ return ch($q); } });
t(19,function(){ $o=new class { function __get($n){ try { throw new XE('a'); } finally { intdiv(1,0); } } }; try { return $o->p; } catch(Throwable $q){ return ch($q); } });
t(20,function(){ $o=new class { function __destruct(){ try { try { throw new XE('a'); } finally { throw new XE('d'); } } catch(XE $q){ echo ch($q); } } }; $o=null; return 'E'; });
echo "#21 end\n";
