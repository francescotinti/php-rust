<?php
enum E: int { case A = 1; case B = -1; } var_dump(E::B->value, E::from(-1), E::tryFrom("-1"), E::tryFrom(1));
