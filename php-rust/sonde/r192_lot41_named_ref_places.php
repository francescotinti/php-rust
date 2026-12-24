<?php
function t3(&$a=null,$b=null,&$c=null){ $a++; $b++; $c++; } class O { public $p = 0; public static $s = 0; public $arr = [0]; } $o = new O; t3(c: $o->p, a: O::$s); var_dump($o->p, O::$s); t3(a: $o->arr[0], c: $undef); var_dump($o->arr, $undef); t3(c: $new['k']['j']); var_dump($new); $v=[0,0,0]; t3(c:$v[2],a:$v[0]); echo implode(' ',$v);
