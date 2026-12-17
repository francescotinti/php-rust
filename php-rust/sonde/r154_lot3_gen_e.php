<?php
class A {} function gen() { yield 1; } (function () { yield 1; })(); var_dump(new A); gen(); var_dump(new A); $g = gen(); unset($g); var_dump(new A); $h = (function () { yield 1; })(); unset($h); var_dump(new A, new A);
