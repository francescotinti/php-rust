<?php
try { var_dump(isset(Nope::$x)); } catch (Error $e) { echo $e->getMessage(); }
