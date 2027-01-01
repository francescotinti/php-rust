<?php
class A{private $p=1;} class B extends A{public $p{get=>'B';}} $b=new B;echo $b->p;try{$b->p=3;}catch(Error $e){echo $e->getMessage();} var_dump($b);
