<?php
function gen() { $x = yield; yield from [1]; return 3; } foreach (gen() as $v) echo $v;
echo "Done\n";
