<?php
class A { public $prop { get => 1; } }
class M extends A {}
class B extends M { public $prop {
 #[Override]
 set { } } }
echo "ok";
