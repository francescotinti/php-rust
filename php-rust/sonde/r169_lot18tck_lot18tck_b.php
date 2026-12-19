<?php
function f() { echo "f\n"; } register_tick_function("f"); register_tick_function(fn() => print("T\n")); declare(ticks=2) { echo "a\n"; echo "b\n"; echo "c\n"; echo "d\n"; } unregister_tick_function("f"); declare(ticks=1) { $u; echo "x\n"; } echo "out\n";
