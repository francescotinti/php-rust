<?php
class A { function m(){ return "A"; } } class B extends A { function m(){ return "B"; } } $b = new B; var_dump(call_user_func([$b, "parent::m"]), call_user_func([$b, "A::m"]), array_map([$b,"parent::m"], [1]));
