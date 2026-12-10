<?php
class A { function __construct(public $p = new stdClass) {} } echo get_class((new A)->p);
echo "Done\n";
