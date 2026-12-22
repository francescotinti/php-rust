<?php
abstract class A { abstract public int $prop { set; } }
class C extends A {
 public protected(set) int $prop = 1; }
