<?php
if (true) { function late() { return 3; } } $c = late(...); echo $c(); $s = "LATE"; $d = $s(...); echo $d();
