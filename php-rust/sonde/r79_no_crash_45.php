<?php
$a = [[3, 1]]; $a[0][] =& $a[0]; sort($a[0]); echo count($a[0]), "\n";
