<?php
abstract class A { abstract public string|int $prop { set; } }
class C extends A {
 public string $prop { set => $value; } }
