<?php
function t(){ try { return array_map("func_get_args", [1]); } catch (Error $e) { return $e->getMessage(); } } var_dump(t());
