<?php
set_error_handler(function ($n, $s) { echo "$n: $s\n"; return true; }); foreach ([["parser" => 1, "zzz_unknown" => 1], ["parser" => 1, "object" => 2, "zzz" => 3], ["object" => 1, "parser" => xml_parser_create(), "q" => 1]] as $a) { try { call_user_func_array("xml_set_object", $a); echo "ran\n"; } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } }
