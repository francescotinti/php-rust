<?php
enum E: int { case P = +3; case Z = -0; } var_dump(E::P->value, E::Z->value, E::from(3), E::from(0));
