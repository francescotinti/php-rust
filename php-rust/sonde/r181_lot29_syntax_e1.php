<?php
try { eval("echo 1; \$a = ;"); } catch (ParseError $e) { echo get_class($e), "|", $e->getMessage(), "|", $e->getLine(), "|", basename($e->getFile()); }
