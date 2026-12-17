<?php
trait T { public const C = 42; } class P { public const C = 42; } echo "pre\n"; class A extends P { use T; } echo "post\n";
