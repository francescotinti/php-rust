<?php
class A { public $c; }
class C extends A {
 #[\Override]
 public static $c; }
echo "ok";
