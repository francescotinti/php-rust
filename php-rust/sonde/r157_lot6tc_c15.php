<?php
trait T { public const C = 1 + 41; } echo "pre\n"; class A { use T; public const C = 42; } echo "post\n";
