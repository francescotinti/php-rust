<?php
function setv(&$p) { $p = 5; } $n = "fresh"; setv($$n); var_dump($fresh);
