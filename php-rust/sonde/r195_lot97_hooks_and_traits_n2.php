<?php
class A{public $p{set($q){$this->p=$q*2;}}} class B extends A{public $p{set{parent::$p::set(q:$value);}}} $b=new B;$b->p=4;echo $b->p;
