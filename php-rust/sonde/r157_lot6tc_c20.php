<?php
trait T { const C = 1; } echo "pre\n"; enum E { use T; const C = 2; } echo "post\n";
