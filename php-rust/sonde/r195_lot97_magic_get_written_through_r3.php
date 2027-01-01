<?php
class A{private $v=1; function &__get($n){return $this->v;}} function inc(&$x){$x++;} $a=new A; inc($a->z); echo $a->z;
