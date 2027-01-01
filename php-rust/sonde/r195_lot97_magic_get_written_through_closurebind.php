<?php
class B{private $d=['x'=>1]; function &__get($n){$r=&$this->d[$n]; return $r;}} $a=new B; $f=function() use(&$a){$a->x=5;}; $s=&$a->x; $s=3; echo $a->x;
