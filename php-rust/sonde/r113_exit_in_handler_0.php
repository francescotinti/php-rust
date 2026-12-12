<?php
set_exception_handler(function ($e) { echo "H\n"; exit(3); }); throw new Exception("a");
