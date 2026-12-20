<?php
foreach ([["a\0b"], ["/bin/echo", ["x\0y"]], ["/bin/echo", [], ["a" => "b\0c"]], ["/bin/echo", [], ["a\0x" => "b"]]] as $a) { try { pcntl_exec(...$a); } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } }
