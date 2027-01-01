<?php
class A{public $a=1;public $v{get=>[new B];}public $w{set{}}protected $p=3{get=>$this->p*2;}} class B{private $q=1{get=>$this->q+1;}public int $un;} var_export(new A);var_export([1,'x'=>new B]);echo var_export(new B,true);
