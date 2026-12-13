<?php
abstract class A { public static ?self $inst = null; static function get() { return static::$inst ??= new static; } } class B extends A {} var_dump(B::get() === B::get(), get_class(A::$inst));
