<?php
$ini = "1=\"foo\"\n2=\"bar\" ; comment\n3= baz \n4= \"foo;bar\"\n5= \"foo\" ; bar ; baz\n6= foo\"bar ; \"ok\n7 = 'x' 'y'\n8 = a b ; c\n9 = x;y\n; whole\nbare\nk =\n"; var_dump(parse_ini_string($ini, false, INI_SCANNER_RAW), parse_ini_string($ini));
