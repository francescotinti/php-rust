<?php
namespace A\B; enum F: int { case A = 1; } echo serialize(F::A), "\n"; var_dump(unserialize(serialize(F::A)) === F::A);
