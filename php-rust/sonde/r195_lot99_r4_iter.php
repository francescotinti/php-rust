<?php
$i=new ArrayIterator(["a"=>1],ArrayIterator::ARRAY_AS_PROPS);var_dump($i->a);$i->b=2;foreach($i as $k=>$v)echo "$k=$v\n";$o=new ArrayObject(new ArrayObject(["q"=>1]),ArrayObject::ARRAY_AS_PROPS);var_dump($o->q);$o->r=3;var_dump(count($o));
