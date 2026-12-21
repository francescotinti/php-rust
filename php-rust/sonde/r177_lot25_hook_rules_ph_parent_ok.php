<?php
class A { public $p { get => 1; } }
class B extends A { public $p { get => parent::$p::get() + 1; } }
echo (new B)->p;
