<?php
class A{public $d=['x'=>[1],'n'=>1]; function &__get($n){echo "G";return $this->d[$n];} function __set($n,$v){echo "S";$this->d[$n]=$v;}} $a=new A; foreach($a->x as &$v)$v=8; unset($v); echo json_encode($a->d);
