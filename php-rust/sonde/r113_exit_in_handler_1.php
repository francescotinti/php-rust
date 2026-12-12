<?php
set_exception_handler(function ($e) { echo "H\n"; exit("bye\n"); }); throw new Exception("a");
