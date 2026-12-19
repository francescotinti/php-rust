<?php
var_dump(mb_parse_str("a=1&b[]=2&b[]=3&c[k]=v", $r)); var_dump($r);
