<?php
class A { public static $c; }
class C extends A {
 #[\Override]
 public static $c; }
echo "ok";
