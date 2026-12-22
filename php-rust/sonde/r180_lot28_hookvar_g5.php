<?php
abstract class A { abstract public int|string $a { get; } }
class B extends A {
 public int $a { get => 2; } }
echo "ok";
