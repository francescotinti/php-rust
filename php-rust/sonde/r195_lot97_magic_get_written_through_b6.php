<?php
class A{private $d=['l'=>[3,[4]]];function &__get($n){return $this->d[$n];}} $a=new A;[$a->l[0],[$a->k]]=[1,[2]];[$x,[&$y]]=$a->l;$y=8;list('a'=>$a->l['z'])=['a'=>6];echo json_encode($a->l),$a->k;
