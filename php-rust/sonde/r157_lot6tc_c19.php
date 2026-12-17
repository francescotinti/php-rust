<?php
trait T { const C = 1; } echo "pre\n"; $o = new class { use T; const C = 2; }; echo "post\n";
