<?php
class A{private $p{get=>'A';}} class B extends A{} $b=new B;var_dump(isset($b->p));$r=&$b->p;unset($b->p);$b->p[]=1;echo json_encode($b);
