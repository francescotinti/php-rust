<?php
class C { function m($flags) { try { var_dump(extract(["this"=>1], $flags, "p")); } catch (Error $e) { echo get_class($e),": ",$e->getMessage(),"\n"; } var_dump(array_keys(get_defined_vars())); } } foreach ([EXTR_OVERWRITE, EXTR_PREFIX_SAME, EXTR_PREFIX_IF_EXISTS] as $f) { (new C)->m($f); }
