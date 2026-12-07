<?php
class D { function __construct(public $t){} function __destruct(){ echo '!',$this->t; } }
class XE extends LogicException { function __destruct(){ echo '^',$this->getMessage(); } }
function ch($e){ $s=''; for($p=$e; $p; $p=$p->getPrevious()) $s.=get_class($p).':'.$p->getMessage().'>'; return $s; }
function t($n,$f){ echo "#$n "; try { $r=$f(); echo '|',is_object($r)?ch($r):(is_array($r)?json_encode($r):$r); } catch(Throwable $e){ echo '|T ',ch($e); } unset($e,$r); echo "\n"; }

class UP extends Exception { public $previous = 'mine'; function __destruct(){ echo '^u'; } }
class UQ extends Exception { protected $previous; function setP($v){ $this->previous=$v; return $this; } function gp(){ return $this->previous; } }
t(1,function(){ try { throw new XE('a'); } finally { throw new UP('u'); } });
t(2,function(){ try { try { throw new XE('a'); } finally { throw new UP('u'); } } catch(UP $u){ return [$u->previous, ch($u)]; } });
t(3,function(){ try { throw new UP('u'); } finally { throw new XE('b'); } });
t(4,function(){ try { try { throw new XE('a'); } finally { throw (new UQ('q'))->setP('zz'); } } catch(UQ $u){ return [$u->gp(), ch($u)]; } });
t(5,function(){ try { try { throw new XE('a'); } finally { throw (new UQ('q'))->setP(new XE('own')); } } catch(UQ $u){ return [get_class($u->gp()).$u->gp()->getMessage(), ch($u)]; } });
t(6,function(){ try { try { throw new XE('a'); } finally { throw new XE('b'); } } catch(XE $q){ $s=(string)$q; return [substr_count($s,'Next'), strpos($s,'XE: a')===0, strlen($s)>0]; } });
t(7,function(){ try { try { throw new XE('a'); } finally { throw new XE('b'); } } catch(XE $q){ $c=clone $q; return ch($c); } });
t(8,function(){ try { try { throw new XE('a'); } finally { throw new XE('b'); } } catch(XE $q){ ob_start(); var_dump($q->getPrevious()===null, $q->getPrevious()->getLine()); return trim(str_replace("\n",' ',ob_get_clean())); } });
t(9,function(){ try { try { throw new XE('a'); } finally { throw new XE('b'); } } catch(XE $q){ $a=(array)$q; $k=array_keys($a); $pk=array_values(array_filter($k, fn($x)=>str_contains($x,'previous'))); return [count($pk), bin2hex($pk[0]??''), is_object($a[$pk[0]]??null)]; } });
t(10,function(){ try { try { throw new XE('a'); } finally { throw new XE('b'); } } catch(XE $q){ return [count($q->getTrace()), $q->getPrevious()->getTraceAsString()===$q->getTraceAsString()]; } });
t(11,function(){ try { try { throw new XE('a',0,new XE('pa')); } finally { throw new XE('b',0,new XE('pb')); } } catch(XE $q){ return ch($q); } });
t(12,function(){ $a=new XE('a'); try { try { throw $a; } finally { throw new XE('b',0,$a); } } catch(XE $q){ return ch($q); } });
t(13,function(){ $a=new XE('a'); $b=new XE('b',0,new XE('m',0,$a)); try { try { throw $a; } finally { throw $b; } } catch(XE $q){ return ch($q); } });
t(14,function(){ $b=new XE('b'); $a=new XE('a',0,new XE('m',0,$b)); try { try { throw $a; } finally { throw $b; } } catch(XE $q){ return ch($q); } });
t(15,function(){ try { try { throw new XE('a'); } finally { try { throw new XE('b'); } finally { try { throw new XE('c'); } finally { throw new XE('d'); } } } } catch(XE $q){ return ch($q); } });
t(16,function(){ try { try { try { throw new XE('a'); } finally { echo 'f1'; } } finally { throw new XE('b'); } } catch(XE $q){ return ch($q); } });
t(17,function(){ $f=function(){ try { throw new XE('a'); } finally { return 'R'; } }; try { try { throw new XE('o'); } finally { echo $f(); throw new XE('b'); } } catch(XE $q){ return ch($q); } });
t(18,function(){ $f=function(){ try { try { throw new XE('a'); } finally { throw new XE('i'); } } finally { return 'R'; } }; echo $f(); return 'E'; });
t(19,function(){ $f=function(){ foreach([1,2] as $v){ try { try { throw new XE('a'.$v); } finally { throw new XE('i'.$v); } } catch(XE $q){ echo ch($q),';'; } } return 'R'; }; echo $f(); return 'E'; });
t(20,function(){ try { try { throw new XE('a'); } finally { try { throw new XE('b'); } catch(XE $q){ echo 'q'; unset($q); echo 'u'; } } } catch(XE $z){ return ch($z); } });
t(21,function(){ try { try { throw new XE('a'); } finally { try { try { throw new XE('b'); } finally { echo 'g'; } } catch(XE $q){ echo 'q'; } } } catch(XE $z){ return ch($z); } });
t(22,function(){ try { try { throw new XE('a'); } finally { try { try { throw new XE('b'); } finally { throw new XE('c'); } } catch(XE $q){ echo ch($q); $q=null; echo ';'; } } } catch(XE $z){ return ch($z); } });
echo "#23 end\n";
