<?php
class A { function m() { return 1; } } try { var_dump(call_user_func(["A", "m"])); } catch (Error $e) { echo get_class($e), ":", $e->getMessage(); }
