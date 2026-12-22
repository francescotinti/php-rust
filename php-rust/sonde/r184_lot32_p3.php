<?php
function t(){ $f="get_defined_vars"; try { return call_user_func_array($f, []); } catch (Error $e) { return $e->getMessage(); } } var_dump(t());
