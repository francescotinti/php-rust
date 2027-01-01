<?php
class A{private array $p=[1]{&get{return $this->p;}} function t(){$this->p[]=2;return $this->p;}} class B extends A{public $p=7;} $b=new B;try{echo json_encode($b->t()),$b->p;}catch(Error $e){echo $e->getMessage();}
