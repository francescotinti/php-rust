<?php
class K { const X = 1; public function f() { static $n = 0; global $g; unset($this->x); return ++$n; } } echo (new K)->f();
echo "Done\n";
