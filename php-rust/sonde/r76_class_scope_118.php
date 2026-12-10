<?php
class Kx { function f() { return eval("return self::class;"); } } echo (new Kx)->f();
echo "Done\n";
