<?php
enum E { case A; case B; } $o = new stdClass; $o->e = E::A; $o->f = E::A; $o->g = $o; echo serialize([E::A, $o, E::B, $o]), "\n"; var_dump(unserialize(serialize([E::A, $o, E::B, $o])));
