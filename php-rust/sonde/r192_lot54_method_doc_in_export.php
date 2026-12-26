<?php
class M { /** doc f */ function f() {} /**
 * multi
 */
 public static function g(int $a) {} function h() {} }
/** fdoc */ function ff() {} echo new ReflectionMethod('M', 'f'), new ReflectionMethod('M', 'g'), new ReflectionMethod('M', 'h'), new ReflectionFunction('ff'); echo new ReflectionClass('M');

