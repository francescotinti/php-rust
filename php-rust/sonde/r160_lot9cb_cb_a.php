<?php
foreach ([[1 => 0, 2 => 0], [], ["a"], ["a", "b", "c"], [0 => "a", 2 => "b"], ["x" => 1, "y" => 2], [1, 2], [1.5, "x"], [new stdClass, 3], ["Nope", "b"]] as $c) { try { $c(); } catch (Error $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } }
