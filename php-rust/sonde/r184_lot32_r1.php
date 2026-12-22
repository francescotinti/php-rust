<?php
class A { function m(){ return "A::m"; } } class B extends A { function m(){ return "B::m"; } function t(){ return call_user_func([$this, "parent::m"]); } } var_dump((new B)->t());
