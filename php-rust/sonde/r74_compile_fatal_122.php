<?php
$o = new class extends ArrayObject implements Countable { function count(): int { return 1; } }; echo count($o);
echo "Done\n";
