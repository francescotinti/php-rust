<?php
set_exception_handler(function ($e) { echo "H\n"; die; }); register_shutdown_function(function () { echo "S\n"; }); throw new Exception("a");
