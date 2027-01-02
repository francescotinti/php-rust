<?php
$a=new ArrayObject([],ArrayObject::STD_PROP_LIST|ArrayObject::ARRAY_AS_PROPS);$a->p=1;$a["q"]=2;var_dump(get_object_vars($a),(array)$a,$a->getFlags());foreach($a as $k=>$v)echo "$k=$v\n";echo serialize($a),"\n";var_dump(unserialize(serialize($a))->p);
