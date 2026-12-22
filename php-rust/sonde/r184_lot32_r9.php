<?php
class A { function m(){ return 1; } } var_dump(is_callable(["A","m"]), is_callable([new A,"m"]), call_user_func([new A,"m"]), is_callable("A::m"), is_callable([new A, "A::m"]));
