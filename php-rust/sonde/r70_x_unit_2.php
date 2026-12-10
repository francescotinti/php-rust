<?php
eval('function late($a = 1, $b = 2) { return "$a-$b"; }'); echo late(b: 5), "\n"; if (true) { function cond($x = 1, $y = 2) { return "$x/$y"; } } echo cond(y: 9), "\n"; try { echo nofn(a: 1); } catch (Error $e) { echo $e->getMessage(), "\n"; }
