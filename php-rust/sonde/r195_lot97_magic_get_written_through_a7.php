<?php
class A{private int $n=1;function &__get($k){return $this->$k;}} $a=new A;$r=&$a->n;try{$r='zz';}catch(Error $e){echo $e->getMessage();}$r='5';var_dump($a->n);
