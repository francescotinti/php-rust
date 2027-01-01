<?php
class A{public $x=['k'=>1];function __construct(){unset($this->x);} function &__get($n){echo 'G';$this->x=['k'=>2];return $this->x;}} $a=new A;$a->x['j']=3;$a->x['l']=4;var_dump($a->x);
