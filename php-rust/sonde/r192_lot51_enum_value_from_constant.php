<?php
enum E: int { const X = 2; case A = self::X * 3; case B = self::X + 1; } var_dump(E::A->value, E::from(3), E::B); enum S2: string { const P = 'pre'; case A = self::P . '_a'; case B = 'x' . 'y'; } var_dump(S2::A->value, S2::from('xy'), S2::tryFrom('pre_a') === S2::A);
