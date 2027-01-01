<?php
class A{public $d=['x'=>[1],'n'=>1]; function &__get($n){echo "G";return $this->d[$n];} function __set($n,$v){echo "S";$this->d[$n]=$v;}} $a=new A; function &g($a){return $a->x;} $r=&g($a); $r=1; echo json_encode($a->d);
