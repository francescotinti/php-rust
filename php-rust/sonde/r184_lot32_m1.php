<?php
function f(): mixed { return 1; } var_dump(f()); function g(): mixed { return null; } var_dump(g()); function h(): mixed { if (rand(0,0)) { return 2; } return "x"; } var_dump(h());
