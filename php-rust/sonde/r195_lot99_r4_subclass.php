<?php
class M extends ArrayObject{public $pub=1;protected $pro=2;private $pri=3;function __get($n){echo "get $n\n";return 9;}function __set($n,$v){echo "set $n\n";}function t(){var_dump($this->pub,$this->pro,$this->pri);$this->dyn=5;var_dump($this->dyn);}}
$m=new M(["k"=>"v"],ArrayObject::ARRAY_AS_PROPS);var_dump($m->k,$m->pub);$m->pub=7;$m->nw=8;var_dump($m->getArrayCopy());$m->t();var_dump($m->getArrayCopy(),isset($m->pro));
