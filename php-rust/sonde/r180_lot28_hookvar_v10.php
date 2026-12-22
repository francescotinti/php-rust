<?php
abstract class A { abstract public string $prop { set(int|string $value); } }
class C extends A {
 public string $prop; }
