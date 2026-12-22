<?php
class A { public static $c; }
class C extends A {
 #[\Override]
 public static mixed $c; }
echo "ok";
