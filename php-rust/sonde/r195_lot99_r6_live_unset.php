<?php
$a=new ArrayObject(["a"=>1,"b"=>2,"c"=>3,"d"=>4]);foreach($a as $k=>$v){echo "$k=$v\n";if($k=="a")unset($a["b"]);if($k=="c")unset($a["c"]);}var_dump(count($a));
$i=new ArrayIterator([1,2,3,4]);foreach($i as $k=>$v){echo "$k=$v\n";if($k==1){$i->offsetUnset(1);}}
