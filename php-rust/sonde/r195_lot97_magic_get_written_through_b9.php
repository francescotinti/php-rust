<?php
class A{public function &__get($n){return $this->$n;}} $a=new A;$a->x[]=1;var_dump($a);$a->x[]=2;var_dump($a);
