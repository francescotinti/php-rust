<?php
class M { function __set($n, $v) { echo "set $n\n"; } } $o = new M; $n = "a"; $o->$n = 1;
