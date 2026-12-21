<?php
class A { public $p { get => 1; } }
class B extends A { public $p { get => parent::$p::foo(); } }
