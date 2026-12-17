<?php
trait T { public const C = 42; } echo "pre\n"; class A { use T; public const C = 42; } echo "post\n"; echo A::C;
