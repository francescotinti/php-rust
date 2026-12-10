<?php
var_dump(class_exists("FiberError")); try { Fiber::suspend(1); } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; }
echo "Done\n";
