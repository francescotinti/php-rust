<?php
trait T { const C = 1; const D = self::C; } echo "pre\n"; class A { use T; const D = 1; } echo A::D, "post\n";
