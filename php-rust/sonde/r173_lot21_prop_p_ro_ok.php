<?php
class A { private int $p; } class B extends A { public readonly int $p; } class C { public readonly int $p; } class D extends C { public readonly int $p; } echo "x";
