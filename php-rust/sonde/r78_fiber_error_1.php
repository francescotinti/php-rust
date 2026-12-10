<?php
try { new FiberError; } catch (Error $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } var_dump((new ReflectionClass("FiberError"))->isFinal(), is_subclass_of("FiberError", "Error"));
echo "Done\n";
