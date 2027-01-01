<?php
class A{private $p{get=>'A';} static function g($o){return $o->p;}} class B extends A{protected $p{get=>'B';}} class C2 extends A{public $p=7;} echo A::g(new B),A::g(new C2);
