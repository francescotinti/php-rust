<?php
class A { function f() { $f = function () { return $this; }; return $f(); } } var_dump((new A)->f() instanceof A);
echo "Done\n";
