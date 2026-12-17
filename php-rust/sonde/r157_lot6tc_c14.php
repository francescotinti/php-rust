<?php
trait T { final public const C = 42; } trait U { public const C = 42; } echo "pre\n"; class A { use T, U; } echo "post\n";
