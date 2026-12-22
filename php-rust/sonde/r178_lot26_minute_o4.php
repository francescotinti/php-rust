<?php
abstract class A { abstract public $prop { set; } }
class B extends A { public $prop {
 #[Override]
 set { } } }
echo "ok";
