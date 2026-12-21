<?php
enum E: int { const N = -2; case A = self::N; case B = -3; } var_dump(E::A->value, E::B->value, E::tryFrom(-2));
