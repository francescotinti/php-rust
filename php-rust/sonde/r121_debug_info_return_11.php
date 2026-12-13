<?php
class C { function __debuginfo() { return 0; } } set_error_handler(function() { echo "H"; }); var_dump(new C);
