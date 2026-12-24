<?php
function &id(&$x){ return $x; } $f='id'; $a=1; $b=&$f($a); $b=9; var_dump($a); $arr=[1,2]; $c=&$f($arr[1]); $c=7; var_dump($arr); $o=new stdClass; $d=&$f($o->p); $d=7; var_dump($o); $cl=function &(&$a){ return $a; }; $z=1; $e=&$cl($z); $e=2; var_dump($z); class C2 { function &__invoke(&$a){ return $a; } } $x=new C2; $w=1; $g=&$x($w); $g=2; var_dump($w);
