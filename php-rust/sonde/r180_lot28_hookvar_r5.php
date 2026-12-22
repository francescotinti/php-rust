<?php
abstract class A { abstract public int $prop { get; set; } }
class C extends A {
 public private(set) int $prop = 1; }
