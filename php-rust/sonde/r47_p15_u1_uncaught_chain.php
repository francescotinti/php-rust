<?php
class XE extends LogicException { function __destruct(){ echo '^',$this->getMessage(); } }
class D { function __construct(public $t){} function __destruct(){ echo '!',$this->t; } }
function ch($e){ $s=''; for($p=$e; $p; $p=$p->getPrevious()) $s.=get_class($p).':'.$p->getMessage().'>'; return $s; }
echo "#1 a\n"; function f(){ try { throw new XE('a'); } finally { throw new XE('b'); } }
echo "#2 "; f();