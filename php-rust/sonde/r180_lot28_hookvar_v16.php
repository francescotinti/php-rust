<?php
class A { public ?A $a { get => null; } }
class B extends A {
 public B $a { get => new B; } }
echo "ok";
