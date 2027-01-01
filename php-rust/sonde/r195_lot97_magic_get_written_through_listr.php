<?php
class A{public $d=['x'=>[1],'n'=>1]; function &__get($n){echo "G";return $this->d[$n];} function __set($n,$v){echo "S";$this->d[$n]=$v;}} $a=new A; [$q]=$a->x; echo $q; $z=[&$a->x]; $z[0]=1; echo json_encode($a->d);
