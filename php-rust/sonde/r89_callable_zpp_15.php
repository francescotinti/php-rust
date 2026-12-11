<?php
enum U { case P; } var_dump(is_callable("U::cases"), is_callable("U::from")); try { array_map("U::from", [1]); } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(); }
