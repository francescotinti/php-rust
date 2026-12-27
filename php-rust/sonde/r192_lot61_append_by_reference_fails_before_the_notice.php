<?php
function val() { return 42; } $arr = [PHP_INT_MAX => "foo"]; try { var_dump($arr[] =& val()); } catch (Error $e) { echo $e->getMessage(), "\n"; } var_dump(count($arr)); $ok = []; var_dump($ok[] =& val()); $o2 = []; $o2['k'] =& val(); var_dump($o2);
