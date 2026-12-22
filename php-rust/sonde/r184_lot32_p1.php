<?php
function t(){ $f="func_num_args"; try { return call_user_func($f); } catch (Error $e) { return $e->getMessage(); } } var_dump(t());
