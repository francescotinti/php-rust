<?php
$a=new ArrayObject([1,2,3]);$x=$a->getIterator();$y=$a->getIterator();$x->next();var_dump($x->key(),$y->key());$a[]=4;var_dump(count($x),iterator_to_array($y));$x[1]=20;var_dump($a[1]);var_dump($x);
