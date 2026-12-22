<?php
function t(){ $q=1; try { return call_user_func("get_defined_vars"); } catch (Error $e) { return $e->getMessage(); } } var_dump(t());
