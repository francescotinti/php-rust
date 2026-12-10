<?php
class A { const C = static function () { return 1; }; } echo (A::C)();
echo "Done\n";
