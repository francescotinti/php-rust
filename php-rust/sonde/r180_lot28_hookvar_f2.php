<?php
class A { public $prop { final get => 1; } }
class B extends A {
 public $prop { set { } } }
echo "ok";
