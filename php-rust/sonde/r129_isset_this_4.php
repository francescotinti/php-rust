<?php
class A { function m() { return function() { return isset($this); }; } } var_dump(((new A)->m())());
