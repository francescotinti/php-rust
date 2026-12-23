<?php
try { var_dump(array_map(fn(int|false $x): string|false => $x, [1, false, "3"])); } catch (TypeError $e) { echo $e->getMessage(); } var_dump(call_user_func(fn(string|false $x) => $x, 12));
