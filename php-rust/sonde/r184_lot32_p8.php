<?php
function t(){ $f="func_get_arg"; try { return call_user_func($f, 0); } catch (Error $e) { return $e->getMessage(); } } var_dump(t(9));
