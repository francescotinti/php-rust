<?php
class C { const J = 3; const float K = self::J * 2; const float L = self::K + 1; const M = self::K; } var_dump(C::K, C::L, C::M, (new ReflectionClass("C"))->getConstants());
