<?php
class A { public static function f() {} } class M extends A {} class B extends M { private static function f() {} } echo "x";
