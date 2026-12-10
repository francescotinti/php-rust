<?php
$a = [3, 1]; $a[] =& $a; arsort($a); echo count($a), "\n";
