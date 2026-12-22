<?php
class A { function m(){ return assert($this instanceof A); } } var_dump((new A)->m());
