<?php
$ini = "a = 1\nb = on\nc = \"q\"\nn = null\nf = 1.5\n[s1]\nx = yes\ny = none\n[s2]\nk[] = 1\nk[] = 2\nm[a] = b\nm[3] = c\n[12]\nz = E_ALL & ~E_NOTICE\n"; foreach ([INI_SCANNER_NORMAL, INI_SCANNER_RAW, INI_SCANNER_TYPED] as $m) { var_dump(parse_ini_string($ini, true, $m)); } var_dump(parse_ini_string($ini));
