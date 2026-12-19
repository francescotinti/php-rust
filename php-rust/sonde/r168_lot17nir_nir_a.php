<?php
function f(int $x): never { if ($x) { throw new Exception("t"); } } foreach ([1, 0] as $x) { try { f($x); } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } }
