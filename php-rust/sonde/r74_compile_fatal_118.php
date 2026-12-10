<?php
class Q { function f(): int { $c = function () { return; }; $c(); return 1; } } echo (new Q)->f();
echo "Done\n";
