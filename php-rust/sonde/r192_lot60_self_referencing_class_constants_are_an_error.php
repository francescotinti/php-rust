<?php
class A { const X = self::Y; const Y = self::X; } class Foo { const A = Foo::B; const B = Foo::A; } class S { const X = self::X; } class P { const A = Q::B; } class Q extends P { const B = P::A; } foreach ([fn() => A::X, fn() => A::Y, fn() => Foo::A, fn() => S::X, fn() => Q::B] as $f) { try { var_dump($f()); } catch (Error $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } }
