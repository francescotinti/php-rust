<?php
class A { public readonly int $v; } class B extends A { public private(set) readonly int $v; } echo "x";
