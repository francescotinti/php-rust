<?php
function f(int|string $a, ?int $b, A|B|null $c, (A&B)|C $d, iterable|int $e, null|false ...$r) { echo "ok"; }
