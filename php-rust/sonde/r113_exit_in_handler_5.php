<?php
ob_start(); echo "buffered\n"; set_exception_handler(function ($e) { echo "H\n"; exit(6); }); throw new Exception("a");
