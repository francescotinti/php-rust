<?php
class A { public $prop { get => 1; } }
class B extends A { function f() { return parent::$prop::get(); } }
