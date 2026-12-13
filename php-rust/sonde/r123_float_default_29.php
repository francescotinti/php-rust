<?php
enum E: int { case A = 1; const float F = self::A->value; } var_dump(E::F);
