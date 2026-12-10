<?php
class A { const C = 1 || $x; } echo A::C ? "t" : "f";
echo "Done\n";
