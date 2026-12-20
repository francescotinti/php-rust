<?php
$p = xml_parser_create(); var_dump(call_user_func_array("xml_parse", ["data" => "<a/>", "parser" => $p, "is_final" => true]), call_user_func_array("iterator_to_array", ["preserve_keys" => false, "iterator" => new ArrayIterator(["x" => 1])])); $f = "iterator_count"; var_dump($f(...["iterator" => new ArrayIterator([1, 2])]));
