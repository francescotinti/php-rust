<?php
class S { function f() { $x = $this; $y = [$this]; return $this->g($this); } function g($o) { return $o === $this; } } var_dump((new S)->f());
echo "Done\n";
