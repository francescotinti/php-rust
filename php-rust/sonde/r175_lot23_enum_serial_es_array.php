<?php
enum E { case A; case B; } echo serialize([E::A, E::A, E::B, "k" => E::B]), "\n";
