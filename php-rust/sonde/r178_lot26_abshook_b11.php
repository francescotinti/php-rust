<?php
abstract class A { abstract function z(); public abstract $a { get; } abstract function m(); }
interface I { function i(); public $q { set; } }
class C extends A implements I { }
echo "ok";
