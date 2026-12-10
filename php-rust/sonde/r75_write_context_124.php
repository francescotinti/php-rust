<?php
$a = [new stdClass]; $a[0]->p = 1; ($a[0])->q = 2; ($a)[0]->r = 3; echo count((array) $a[0]);
echo "Done\n";
