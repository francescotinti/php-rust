<?php
class A { function g() {} function f(int $a) {} } class B extends A { function f(string $a) {} protected function g() {} } echo "x";
