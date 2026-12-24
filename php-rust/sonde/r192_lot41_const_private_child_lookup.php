<?php
class A { private const P = 1; static function viaChild(){ try { return B::P; } catch (Error $e) { return $e->getMessage(); } } } class B extends A {} var_dump(A::viaChild()); $f = function(){ return A::P; }; try { $f(); } catch (Error $e) { echo $e->getMessage(), "\n"; } var_dump(Closure::bind($f, null, A::class)());
