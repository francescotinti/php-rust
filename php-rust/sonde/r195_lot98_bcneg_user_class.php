<?php
class A { const X = 1; public int $p = 1; function m(int $a = 1): static { return $this; } }
echo new ReflectionClass("A");
