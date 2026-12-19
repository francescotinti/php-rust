<?php
function g($flags){ try { var_dump(extract(["this"=>1, "a"=>2], $flags, "p")); } catch (Error $e) { echo get_class($e),": ",$e->getMessage(),"\n"; } var_dump(array_keys(get_defined_vars())); } foreach ([EXTR_OVERWRITE, EXTR_SKIP, EXTR_PREFIX_SAME, EXTR_PREFIX_ALL, EXTR_PREFIX_INVALID, EXTR_IF_EXISTS, EXTR_PREFIX_IF_EXISTS, EXTR_REFS] as $f) { echo "flag $f\n"; g($f); }
