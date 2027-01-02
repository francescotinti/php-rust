<?php
class S extends ArrayObject{public $p=1;function __construct(){parent::__construct($this);}}
$s=new S;$s["k"]=2;var_dump(count($s),$s->getArrayCopy());var_dump($s);echo serialize($s),"\n";$s->ksort();var_dump(array_keys($s->getArrayCopy()));
