<?php
$k = "nope"; $r = $$k ?? ($nope = 7); echo $r, $nope, "\n";
