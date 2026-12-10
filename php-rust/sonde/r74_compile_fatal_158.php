<?php
abstract class AB { abstract function f(): void; function g(): void { if (1) { return; } } function h(): ?static { return null; } }
echo "Done\n";
