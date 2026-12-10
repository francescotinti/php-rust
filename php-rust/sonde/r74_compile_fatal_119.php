<?php
function o(): int { $f = function () { yield 1; }; return 1; } echo o();
echo "Done\n";
