<?php
class B{public $i;function __construct(){$this->i=new C;}} class C{private $d=['m'=>[1]];function &__get($n){return $this->d[$n];}} $b=new B;$b->i->m[]=2;$r=&$b->i->m[0];$r=7;$n='m';$b->i->$n[]=3;$q=&$b->i->$n;$q[]=4;unset($b->i->m[1]);sort($b->i->m);echo json_encode($b->i->m);
