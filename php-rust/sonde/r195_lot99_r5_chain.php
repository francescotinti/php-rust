<?php
$a=new ArrayObject(["b"=>2,"a"=>1]);$b=new ArrayObject($a);$b->ksort();var_dump($a->getArrayCopy(),$b->getArrayCopy());$b["c"]=3;var_dump(count($a));echo serialize($b),"\n";var_dump($b);
