<?php
readonly class R { public int $d; function __construct() { $this->d = 1; } function f() { $this->zz = 1; } } $o = new R; try { $o->f(); } catch (Error $e) { echo $e->getMessage(), "\n"; } try { var_dump(isset($o->zz)); unset($o->zz); var_dump($o->zz ?? "d"); } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } echo "end\n";
