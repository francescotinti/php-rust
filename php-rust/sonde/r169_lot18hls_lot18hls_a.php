<?php
highlight_string('<?php echo "a", 1 + $b; // c' . "\n" . 'function f() { return __LINE__; } ?>' . "\n<b>html</b>"); echo "\n"; var_dump(highlight_string("no php here", true));
