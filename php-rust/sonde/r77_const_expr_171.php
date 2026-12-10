<?php
class Vo { const A = PHP_VERSION_ID > 1 ? "new" : $old; const B = PHP_INT_SIZE === 8 && true; const C = M_PI > 3 ? 1 : nope(); const D = E_ALL ?: $x; const E = PHP_OS ?? $y; } echo Vo::A, Vo::C;
echo "Done\n";
