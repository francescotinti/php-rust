<?php
class A{private $d=['q'=>null,'z'=>1];function &__get($n){return $this->d[$n];}} $a=new A;echo $a->q??5;$v=$a->z;$v=9;$w=[$a->z];$w[0]=8;echo $a->z;function f($x){$x=4;}f($a->z);echo $a->z;$m=match(true){default=>$a->z};$m=3;echo $a->z;$t=$a->z?:0;$t=6;foreach([$a->z] as $s){$s=7;}echo $a->z;function g($a){return $a->z;}$y=g($a);$y=2;echo $a->z;var_dump($a->q===null,is_null($a->q),$a?->q);
