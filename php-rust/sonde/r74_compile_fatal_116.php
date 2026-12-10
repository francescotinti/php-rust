<?php
$f = fn(): int => 1; $g = fn(): ?int => null; $h = static fn(): void => print("x"); echo $f();
echo "Done\n";
