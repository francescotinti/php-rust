<?php
class Hx { function f() { function inner_h() { return 1; } return self::class; } } echo (new Hx)->f();
echo "Done\n";
