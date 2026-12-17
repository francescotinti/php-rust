<?php
function &foo() { static $var = "ok"; return $var; } function &bar() { return foo(); } $a =& bar(); echo "$a\n"; $a = "changed"; echo foo(), "\n";
