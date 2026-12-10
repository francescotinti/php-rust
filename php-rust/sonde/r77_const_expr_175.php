<?php
class Vr { const A = __LINE__ + 1; const B = __FUNCTION__ . __METHOD__ . __NAMESPACE__; const C = \E_ALL; const D = TRUE; const E = Null; const F = INF; const G = NAN; const H = PHP_FLOAT_EPSILON * 2.0; } var_dump(Vr::D, Vr::E);
echo "Done\n";
