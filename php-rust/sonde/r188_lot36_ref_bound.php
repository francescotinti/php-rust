<?php
function r(&$x){$x=9;} function &g(){global $G; return $G;} $G=1; r(g()); var_dump($G); function ra(&$x){$x[]=9;} class O{ public $a=[]; function &ra(){return $this->a;} } $o=new O; ra($o->ra()); var_dump($o->a); $b=5; r($a = &$b); var_dump($a,$b); function &lit(){ return 5; } r(lit()); echo "ok\n";
