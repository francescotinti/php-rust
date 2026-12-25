<?php
echo "start\n"; class A { function f(string $x) {} } class B extends A { function f(int $x) {} } echo "end\n";
