<?php
function t(){ $a=1; return func_get_args(); } var_dump(t(1,2)); function u(){ return func_num_args() + func_get_arg(0); } var_dump(u(5)); function v(){ $q=1; return get_defined_vars(); } var_dump(v());
