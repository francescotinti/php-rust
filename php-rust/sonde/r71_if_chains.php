<?php
try { assert(0 && function() { if ($a) echo 1; else if ($b) echo 2; else if ($c) echo 3; }); } catch (Error $e) { echo $e->getMessage(), "\n"; }
