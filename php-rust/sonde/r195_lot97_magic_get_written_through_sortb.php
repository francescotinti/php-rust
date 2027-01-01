<?php
class A{public $d=['x'=>[1],'n'=>1]; function &__get($n){echo "G";return $this->d[$n];} function __set($n,$v){echo "S";$this->d[$n]=$v;}} $a=new A; $a->d['x']=[3,1]; sort($a->x); echo json_encode($a->d);
