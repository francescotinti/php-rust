<?php
function t(){ $f = func_get_args(...); try { return $f(); } catch (Error $e) { return $e->getMessage(); } } var_dump(t(1));
