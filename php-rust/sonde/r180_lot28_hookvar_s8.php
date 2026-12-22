<?php
class X {} class Y extends X {}
class A { public X $a { set(X $value) { $this->a = $value; } } }
class B extends A {
 public X $a {
 set(Y $value) { $this->a = $value; } } }
