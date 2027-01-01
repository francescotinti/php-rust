<?php
class A{private $d=[];function &__get($n){return $this->d[$n];}function __set($n,$v){echo 'S';$this->d[$n]=$v;}} $a=new A;$a->x['a']??=1;$a->x['a']??=2;$a->q??=3;echo json_encode($a->x),$a->q;
