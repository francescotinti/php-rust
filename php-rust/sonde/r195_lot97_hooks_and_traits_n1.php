<?php
class A{public mixed $p;} class B extends A{public mixed $p{set{try{parent::$p::set(value:42);parent::$p::set(unk:1);}catch(Error $e){echo $e->getMessage();}}}} $b=new B;$b->p=1;echo $b->p;
