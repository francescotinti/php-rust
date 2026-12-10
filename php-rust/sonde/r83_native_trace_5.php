<?php
function gen() { debug_print_backtrace(); yield 1; } foreach (gen() as $v) {} $g = gen(); $g->current();
