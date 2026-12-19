<?php
$ini = "a = PHP_VERSION\nb = 1|2\nc = !0\nd = (1|4)^5\ne = ~5\nf = Undefined_Const\ng = \"dq \\\" e \\\\ x\"y'z'\nh = \"multi\nline\"\ni = /p/a.txt\nj = 010\nk = -5\nl = 12abc\nm = \${L18_NOPE:-dflt}\n"; var_dump(parse_ini_string($ini), parse_ini_string($ini, false, INI_SCANNER_TYPED));
