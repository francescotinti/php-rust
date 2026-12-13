<?php
try { var_dump(Nope::$x ?? 1); } catch (Error $e) { echo $e->getMessage(); }
