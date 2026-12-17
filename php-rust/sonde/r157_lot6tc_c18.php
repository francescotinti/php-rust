<?php
trait T { const C = 1; } trait U { const C = 1; } echo "pre\n"; class A { use T, U; const C = 1; } echo A::C, "post\n";
