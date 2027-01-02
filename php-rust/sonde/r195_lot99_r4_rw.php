<?php
$a=new ArrayObject(["x"=>1],ArrayObject::ARRAY_AS_PROPS);var_dump($a->x,isset($a->x),isset($a->y),property_exists($a,"x"));$a->y=2;$a->x++;unset($a->x);var_dump($a->getArrayCopy(),count($a),(array)$a);$a->z[]=1;var_dump($a["z"]??null);try{echo $a->nope;}catch(Throwable $e){echo get_class($e);}echo "\n";var_dump($a);
