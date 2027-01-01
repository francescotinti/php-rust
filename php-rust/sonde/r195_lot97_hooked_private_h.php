<?php
class A{private $p=1;} class B extends A{public $p{set{echo 's';}}} $b=new B;$b->p=3;try{echo $b->p;}catch(Error $e){echo $e->getMessage();}
