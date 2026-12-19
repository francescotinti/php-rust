<?php
foreach ([5, null, [], 1.5, true, "NoSuch", new stdClass] as $v) { try { var_dump(property_exists($v, "a")); } catch (Error $e) { echo get_class($e),": ",$e->getMessage()," "; } }
