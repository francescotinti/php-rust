<?php
trait T { const C = 1.0; } echo "pre\n"; class A { use T; const C = 1; } echo "post\n";
