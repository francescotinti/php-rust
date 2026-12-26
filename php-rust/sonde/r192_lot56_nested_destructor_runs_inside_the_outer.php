<?php
class B { function __destruct() { echo "~B "; } } class A { public $b; function __destruct() { echo "A1 "; $this->b = null; echo "A2 "; } } $a = new A; $a->b = new B; $a = null; echo "end";
