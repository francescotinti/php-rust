<?php
function t(){ try { return call_user_func("func_get_args"); } catch (Error $e) { return $e->getMessage(); } } var_dump(t(4,5));
