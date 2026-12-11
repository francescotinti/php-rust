<?php
enum Z: int { case A = 1; } echo json_encode(array_map(["Z", "from"], [1])), json_encode(array_map("Z::tryFrom", [1, 9])), json_encode(call_user_func("Z::cases")), json_encode(call_user_func_array([Z::class, "from"], ["value" => 1]));
