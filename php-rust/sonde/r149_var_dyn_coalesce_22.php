<?php
$f = fn($k) => $$k ?? "d"; echo $f("zz"), $f("k"), "\n";
