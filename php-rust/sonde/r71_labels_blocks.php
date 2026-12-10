<?php
try { assert(0 && function() { L: goto L; break 2; continue; { { echo 1; } } ; ; }); } catch (Error $e) { echo $e->getMessage(), "\n"; }
