<?php
abstract class A { abstract function f(); } $o = new class(1) extends A { function __construct($a) {} function f() {} }; echo "x";
