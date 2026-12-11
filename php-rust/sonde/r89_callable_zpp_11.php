<?php
function g($x) { return array_map("nofn", $x); } try { g([1]); } catch (TypeError $e) { echo $e->getLine(), "\n", $e->getTraceAsString(); }
