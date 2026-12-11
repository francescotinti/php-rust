<?php
enum Z: int { case A = 1; } var_dump(is_callable(["Z", "from"]), is_callable("Z::tryFrom"), is_callable(["Z", "cases"]), is_callable([Z::A, "from"]));
