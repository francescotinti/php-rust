<?php
class A { const C = PHP_INT_SIZE ? 1 : $x; } echo A::C;
echo "Done\n";
