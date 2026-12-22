<?php
class A { private static $c; }
class C extends A {
 #[\Override]
 public static $c; }
echo "ok";
