<?php
class A { public $a { set(int $value) { $this->a = $value; } } }
class B extends A {
 public $a {
 set(string $value) { $this->a = $value; } } }
