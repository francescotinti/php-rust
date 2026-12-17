<?php
class A {} function f1(?int $a = null) {} function f2(int|null $a = null) {} function f3(mixed $a = null) {} function f4(null|A $a = null) {} function f5(int|string $a = null) {} function f6(A $a = NULL) {} function f8(callable $a = null) {} function f9(iterable $a = null) {} function f10(int $a = \null) {} function f11(int $a = (null)) {} echo "ok\n";
