<?php
class C{public $b=2;public $a=3;public $c=1;}
$c=new C;$o=new ArrayObject($c);$o->asort();var_dump($c,$o->getArrayCopy());$o->ksort();var_dump(array_keys(get_object_vars($c)));$o->uasort(fn($x,$y)=>$y<=>$x);var_dump($c);$o->uksort(fn($x,$y)=>strcmp($y,$x));var_dump(array_keys((array)$c));
