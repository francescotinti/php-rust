<?php
class A{private $p{set{echo 'A::set';}} function w(){$this->p=3;}} class B extends A{public $p{set{echo 'B::set';}}} (new B)->w();
