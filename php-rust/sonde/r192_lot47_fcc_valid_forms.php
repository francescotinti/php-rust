<?php
function foo() { return 1; } class A { function m() { return 2; } static function s() { return 3; } } $a = new A; $f = foo(...); $g = $a->m(...); $h = A::s(...); echo $f(), $g(), $h(), var_export($a?->m(), true);
