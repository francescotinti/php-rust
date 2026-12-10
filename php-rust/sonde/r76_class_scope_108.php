<?php
class Cx { function f() { return new class { function g() { return self::class; } }; } } echo strlen(get_class((new Cx)->f())) > 5;
echo "Done\n";
