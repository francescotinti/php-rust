<?php
class A { function m() { return "A::m"; } } class B { function n() { return A::m(); } } try { var_dump((new B)->n()); } catch (Error $e) { echo $e->getMessage(); }
