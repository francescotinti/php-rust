<?php
enum E: int { case A = -9223372036854775807; } var_dump(E::A->value);
