<?php
var_dump(get_extension_funcs(true), get_extension_funcs("ZEND") === get_extension_funcs("core"), array_slice(get_extension_funcs("zend"), 0, 5), get_extension_funcs("nope"), get_extension_funcs("ctype"), get_extension_funcs("json"), gettype(get_extension_funcs("standard")), in_array("strlen", get_extension_funcs("core")), in_array("str_replace", get_extension_funcs("Standard")));
