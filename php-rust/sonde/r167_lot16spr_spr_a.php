<?php
foreach ([5, null, "s", new stdClass, 1.5] as $v) { try { var_dump([...$v]); } catch (Error $e) { echo get_class($e),": ",$e->getMessage(),"\n"; } }
