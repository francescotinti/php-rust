<?php
$a=new ArrayObject(["x"=>1]);var_dump(isset($a->x));$a->y=2;var_dump($a->getArrayCopy(),$a->y);$a->setFlags(ArrayObject::ARRAY_AS_PROPS);var_dump($a->x,isset($a->y),$a->getFlags());$a->setFlags(0);var_dump(isset($a->x),$a->y);
