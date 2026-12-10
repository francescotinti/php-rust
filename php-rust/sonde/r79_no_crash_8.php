<?php
function mk() { return new class { function __destruct() { global $g; echo "anon $g\n"; } }; } $g = "G"; $o = mk(); $p = [$o, mk()];
