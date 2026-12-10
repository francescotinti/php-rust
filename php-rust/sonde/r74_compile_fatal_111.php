<?php
namespace N; abstract class A { abstract function f(); } class B extends A { function f() { return static::class; } } echo (new B)->f();
echo "Done\n";
