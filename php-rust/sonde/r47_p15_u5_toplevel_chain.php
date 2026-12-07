<?php
class XE extends LogicException { function __destruct(){ echo '^',$this->getMessage(); } }
class D { function __construct(public $t){} function __destruct(){ echo '!',$this->t; } }
function ch($e){ $s=''; for($p=$e; $p; $p=$p->getPrevious()) $s.=get_class($p).':'.$p->getMessage().'>'; return $s; }
echo "#1 a\n";
try { try { throw new XE('a'); } finally { echo "#2 F\n"; throw new XE('b'); } } catch(XE $q){ echo "#3 ",ch($q),"\n"; }
$q=null; echo "\n#4 n\n";
foreach([1,2] as $v){ try { try { throw new XE("a$v"); } finally { foreach([new D("i$v")] as $w){ throw new XE("b$v"); } } } catch(XE $q){ echo "#",4+$v," ",ch($q),"\n"; } }
echo "\n#7 e\n"; $q=null; echo "\n#8 e\n";
try { throw new XE('z'); } finally { echo "#9 last\n"; throw new D('notthrowable'); }