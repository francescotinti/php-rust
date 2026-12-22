<?php
function f(): mixed { foreach ([1] as $v) { return $v; } } var_dump(f()); function g(): mixed { while (true) { return 7; } } var_dump(g()); function h(): mixed { switch (1) { case 1: return 8; } } var_dump(h());
