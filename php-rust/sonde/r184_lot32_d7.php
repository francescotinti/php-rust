<?php
function t(){ try { return call_user_func_array("get_defined_vars", []); } catch (Error $e) { return $e->getMessage(); } } var_dump(t());
