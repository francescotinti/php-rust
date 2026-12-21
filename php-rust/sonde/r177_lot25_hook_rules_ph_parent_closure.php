<?php
class A { public $p { get => 1; } }
class B extends A { public $p { get { return (fn() => parent::$p::get())(); } } }
echo "ok";
