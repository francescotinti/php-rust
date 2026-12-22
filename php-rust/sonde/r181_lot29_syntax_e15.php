<?php
register_shutdown_function(function(){ echo "shutdown"; });
echo "x";
eval("foo(;");
