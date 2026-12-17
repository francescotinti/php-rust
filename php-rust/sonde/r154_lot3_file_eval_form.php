<?php
set_error_handler(function ($n, $s, $f, $l) { echo "[$n] $s :$l\n"; return true; }); eval("function ef(int \$a = null) {} class _ {} echo \"e\\n\";"); echo "ok\n";
