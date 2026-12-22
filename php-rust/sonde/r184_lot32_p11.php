<?php
function t(){ $f="get_defined_vars"; $q=1; try { return call_user_func($f); } catch (Error $e) { return $e->getMessage(); } } var_dump(t());
