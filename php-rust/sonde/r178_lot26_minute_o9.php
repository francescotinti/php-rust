<?php
trait T { public $p {
 #[Override]
 get => 1; } }
class A { public $p { get => 0; } }
class B extends A { use T; }
class C { use T; }
echo "ok";
