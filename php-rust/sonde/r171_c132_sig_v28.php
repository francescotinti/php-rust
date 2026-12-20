<?php
class A{static function m(int $a): int{return 1;}} class B extends A{static function m(int|string $a, $b = 0): int{return 2;}} echo B::m(1);
