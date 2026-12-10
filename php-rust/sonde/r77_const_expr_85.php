<?php
class A { public $p = static function () { return 2; }; } echo ((new A)->p)();
echo "Done\n";
