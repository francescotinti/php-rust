<?php
class A{private $d=['q'=>null];function &__get($n){return $this->d[$n];}} $a=new A;$b=clone $a;$c=$a;$z=$a->q;$a->q[]=1;var_dump($a,$b,$z);
