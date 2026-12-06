<?php
class T{public string $s='9';}
function f(int|float &...$r){return $r;}
$o=new T;$x=&$o->s;$v='4.5';var_dump(f($v),$v);
f($o->s);var_dump($o->s);
$q='zz';f($q);
