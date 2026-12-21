<?php
class A { public $bar { get => 1; } }
class B extends A { public $foo { get => parent::$bar::get(); } }
