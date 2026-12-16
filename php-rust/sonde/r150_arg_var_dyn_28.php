<?php
function inc(&$p) { return ++$p; } $n = "c"; $c = 1; echo inc($$n) + inc($$n) * 2, $c, "\n";
