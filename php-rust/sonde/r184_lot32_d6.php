<?php
function t(){ try { return call_user_func("func_num_args"); } catch (Error $e) { return $e->getMessage(); } } var_dump(t());
