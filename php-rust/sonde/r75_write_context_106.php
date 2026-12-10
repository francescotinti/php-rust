<?php
class Q { public $p = []; static $s = []; function f() { $this->p[] = 1; self::$s["k"][] = 2; static::$s[] = 3; $this->g()->p = 5; $x = &$this->p[0]; [$this->p[1], self::$s[9]] = [7, 8]; foreach ([1] as $this->p[2]) {} foreach ([[1, 2]] as [$a, $this->p[3]]) {} unset($this->p[0], self::$s["k"]); $this->p[2]++; --self::$s[9]; return count($this->p); } function g() { return $this; } } echo (new Q)->f();
echo "Done\n";
