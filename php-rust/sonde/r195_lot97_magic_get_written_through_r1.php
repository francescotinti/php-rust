<?php
class A{private $d=['x'=>[1]]; function &__get($n){return $this->d[$n];}} $a=new A; $r=&$a->x; $r[]=2; $a->x[]=3; foreach($a->x as $v) echo $v;
