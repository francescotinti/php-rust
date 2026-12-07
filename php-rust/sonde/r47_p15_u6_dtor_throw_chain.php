<?php
class XE extends LogicException { function __destruct(){ echo '^',$this->getMessage(); } }
class D { function __construct(public $t){} function __destruct(){ echo '!',$this->t; } }
function ch($e){ $s=''; for($p=$e; $p; $p=$p->getPrevious()) $s.=get_class($p).':'.$p->getMessage().'>'; return $s; }
class DT { function __destruct(){ throw new XE('dt'); } }
function f(){ $d=new DT; throw new XE('a'); }
echo "#1 "; try { f(); } catch(XE $q){ echo ch($q); } $q=null; echo "\n";
function g(){ try { $d=new DT; throw new XE('a'); } finally { echo 'F'; } }
echo "#2 "; try { g(); } catch(XE $q){ echo ch($q); } $q=null; echo "\n";
function h(){ foreach([new DT] as $v){ try { unset($v); throw new XE('a'); } finally { echo 'F'; } } }
echo "#3 "; try { h(); } catch(XE $q){ echo ch($q); } $q=null; echo "\n#4 end\n";