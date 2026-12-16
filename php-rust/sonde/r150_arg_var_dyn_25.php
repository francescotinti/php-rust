<?php
function id(&$p) { $p .= "!"; return $p; } $n = "s"; $s = "a"; echo strtoupper(id($$n)), $s, "\n";
