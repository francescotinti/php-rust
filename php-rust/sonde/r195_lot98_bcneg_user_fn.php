<?php
function f(int $a, $b = 5): ?string { return null; }
echo new ReflectionFunction("f");
