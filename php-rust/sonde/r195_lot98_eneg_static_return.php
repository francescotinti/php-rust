<?php
class A extends DateTimeImmutable {
    function modify(string $m): static { return $this; }
}
echo "ok\n";
