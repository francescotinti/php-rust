<?php
$a=new ArrayObject([1,2,3]);foreach($a as $k=>$v){echo "$k=$v\n";if($k==0)$a->exchangeArray(["x"=>9,"y"=>8]);}$it=$a->getIterator();$a->exchangeArray([7]);var_dump(iterator_to_array($it));
