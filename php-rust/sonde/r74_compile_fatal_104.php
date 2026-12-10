<?php
class C { function __construct() { return; } function m(): static { return $this; } } new C;
echo "Done\n";
