<?php
class A{private $d=['l'=>[3]];function &__get($n){return $this->d[$n];}} $a=new A;$c=clone $a;$c->l[]=4;echo json_encode([$a->l,$c->l]);function &f($o){return $o->l[0];}$r=&f($a);$r=0;echo json_encode($a->l);
