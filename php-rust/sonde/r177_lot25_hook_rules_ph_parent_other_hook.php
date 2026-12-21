<?php
class A { public $foo { get => 1; } }
class B extends A { public $foo { set { parent::$foo::get(); } } }
