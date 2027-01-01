<?php
class A{private $p=1{get=>$this->p*2;} function t(){return $this->p;}} class B extends A{} $b=new B;echo $b->t();try{echo $b->p;}catch(Error $e){echo $e->getMessage();}$b->p=4;echo $b->p,$b->t();
