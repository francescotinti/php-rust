<?php
enum E: int { case A = -5; case B = -6; } var_dump(E::cases(), E::A === E::from(-5));
