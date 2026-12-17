<?php
trait T { public const C = 42; } trait U { public const C = 43; } echo "pre\n"; class A { use T, U; } echo "post\n";
