<?php
class B{private $x=1; function &__get($n){return $this->x;}} $a=new B; $b=2; try{$a->x=&$b;}catch(Error $e){echo $e->getMessage();}
