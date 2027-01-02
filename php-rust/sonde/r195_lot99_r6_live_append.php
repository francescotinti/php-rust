<?php
$a=new ArrayObject([1,2]);$n=0;foreach($a as $k=>$v){echo "$k=$v\n";if($n++<2)$a[]=$v+10;}
$i=new ArrayIterator([1,2]);$n=0;foreach($i as $k=>$v){echo "$k=$v\n";if($n++<2)$i[]=$v+10;}
