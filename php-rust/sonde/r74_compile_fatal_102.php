<?php
function g(): int { yield 1; return; } foreach (g() as $x) echo $x;
echo "Done\n";
