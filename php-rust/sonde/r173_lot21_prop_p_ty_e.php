<?php
class A { public ?int $v; } class B extends A { public int|null $v; } class C extends A { public null|int $v; } echo "x";
