<?php
set_error_handler(function ($n, $s, $f, $l) { echo "$n: $s @$l\n"; return true; }); class T { function s($p, $n, $a) { echo "start $n\n"; } function e($p, $n) { echo "end $n\n"; } } $p = xml_parser_create(); xml_set_object($p, new T); xml_set_element_handler($p, "s", "e"); xml_parse($p, "<a><b/></a>", true);
