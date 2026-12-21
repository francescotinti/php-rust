<?php
class P { public int $bar = 1; }
class C extends P { public private(set) int $bar { get => 1; } }
echo "ok";
