<?php
readonly class R { public int $d; function __construct() { $this->d = 1; } function f() { $this->zz = 1; } } $o = new R; try { $o->f(); } catch (Error $e) { echo $e->getMessage(), "\n"; } try { $n = "zz"; $o->$n = 1; } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } echo "end\n";
