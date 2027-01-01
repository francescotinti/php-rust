<?php
class A extends DateTimeImmutable {
    function setTime(int $h, int $m, int $s = 0, int $u = 0): static { return $this; }
}
echo "ok\n";
