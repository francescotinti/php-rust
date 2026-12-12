<?php
function g() { yield 1; } $g = g(); $g->current(); try { $g->throw(new stdClass); } catch (Throwable $e) { echo get_class($e), ":", $e->getMessage(), "\n"; }
