<?php
class X {} class Y extends X {}
class A { public Y $a { set(Y $value) { $this->a = $value; } } }
class B extends A {
 public Y $a { set(X $value) { $this->a = $value; } } }
echo "ok";
