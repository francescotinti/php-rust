<?php
class A { private $prop { get => 1; } }
class B extends A { public $prop {
 #[Override]
 get => 2; } }
echo "ok";
