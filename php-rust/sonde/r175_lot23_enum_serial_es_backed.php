<?php
enum F: string { case A = "a"; } echo serialize(F::A), "\n"; var_dump(unserialize(serialize(F::A)));
