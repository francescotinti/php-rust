<?php
class A { function m(){ return "A"; } } class B extends A {} $b = new B; var_dump(is_callable([$b, "parent::m"]), is_callable([$b, "parent::nope"]), is_callable([$b, "X::m"]), is_callable(["B","self::m"]));
