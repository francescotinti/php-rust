<?php
function g($a,$b){yield 1;}
register_shutdown_function('g',1);
echo "end\n";
