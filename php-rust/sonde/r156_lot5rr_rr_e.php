<?php
function &g1() { return strlen("ab"); } function &g2() { return max(1, 2); } function &g3() { return 1 + 2; } function &g4() { return new stdClass; } function &g5() { return (function () { return 1; })(); } var_dump(g1(), g2(), g3(), g5()); var_dump(get_class(g4()));
