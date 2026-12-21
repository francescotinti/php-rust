<?php
function a(): Generator { yield 1; } function b(): iterable { yield 1; } function c(): Traversable|int { yield 1; } function d(): mixed { yield 1; } function e(): object { yield 1; } function f(): Iterator { yield 1; }
echo "ok";
