<?php
class T {} $p = xml_parser_create(); $t = new T; var_dump(xml_set_object($p, $t)); echo "ok\n";
