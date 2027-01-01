<?php
class A{function &__get($n){echo "G$n ";$z=[1];return $z;}} $a=new A;$a->x[]=2;$a->x['a']['b']=3;foreach($a->y as $k=>&$v)$v++;echo count($a->x);
