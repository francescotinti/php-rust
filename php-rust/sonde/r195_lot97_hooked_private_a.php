<?php
class A{private $p{get=>'A::get';} function r(){return $this->p;}} class B extends A{public $p{get=>'B::get';}} echo (new B)->r();
