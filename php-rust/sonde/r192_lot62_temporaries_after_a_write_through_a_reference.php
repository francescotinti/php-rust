<?php
function &g() { static $s = [1,2]; return $s; } function h() { return ['h']; } function k() { return new ArrayObject([1]); } g()[0] = 'a'; $x = h(); $x[0] = 'x'; k()[0] = 9; h()[0] = 'lost'; $y = k(); $y[] = 2; var_dump(g(), $x, h(), count($y)); foreach ([1, 2] as $i) { g()[] = $i; $t = h(); $t[] = $i; } var_dump(g(), $t);
