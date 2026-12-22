<?php
class A { public $prop { set { } } }
class B extends A { public $prop {
 #[Override]
 get => 1; } }
echo "ok";
