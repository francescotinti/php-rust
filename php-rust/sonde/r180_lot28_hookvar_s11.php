<?php
class A { public $a { set(int|string $value) { $this->a = $value; } } }
class B extends A {
 public $a {
 set { $this->a = $value; } } }
echo "ok";
