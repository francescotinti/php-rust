<?php
trait T { public const C = 42; } interface I { const C = 42; } echo "pre\n"; class A implements I { use T; } echo "post\n";
