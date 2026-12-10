<?php
class A { const C = 1 ? 2 : $x; } echo A::C;
echo "Done\n";
