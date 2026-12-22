<?php
function t(){ try { return array_map("func_num_args", []); } catch (Error $e) { return $e->getMessage(); } } var_dump(t());
