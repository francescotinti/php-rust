<?php
set_error_handler(function ($n, $s) { echo "[$n] $s\n"; return true; }); eval("function ef(int \$a = null, \$b) {} class _ {} class Q { private function __call(\$a, \$b) {} } echo \"e\\n\";"); echo "ok\n";
