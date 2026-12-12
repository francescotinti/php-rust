<?php
set_exception_handler(function ($e) { echo "H1\n"; exit(2); }); register_shutdown_function(function () { throw new Exception("late"); }); echo "main\n";
