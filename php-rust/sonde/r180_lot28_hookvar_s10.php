<?php
class A { public int $a { set(int|string $value) { $this->a = (int)$value; } } }
class B extends A {
 public int $a {
 set { $this->a = $value; } } }
