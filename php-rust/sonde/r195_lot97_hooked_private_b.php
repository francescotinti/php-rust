<?php
class A{private $p=1; function r(){return $this->p;}} class B extends A{public $p{get=>'B::get';}} echo (new B)->r();
