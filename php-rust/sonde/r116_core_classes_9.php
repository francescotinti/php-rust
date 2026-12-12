<?php
class NN { #[NoDiscard("use it")] function f(): int { return 1; } } (new NN)->f(); $a = (new ReflectionMethod("NN", "f"))->getAttributes()[0]; var_dump($a->newInstance()->message);
