<?php
set_exception_handler(function ($e) { echo "handled ", $e->getMessage(), "\n"; }); register_shutdown_function(function () { throw new Exception("s1"); }); register_shutdown_function(function () { echo "second\n"; });
echo "Done\n";
