<?php
set_exception_handler(function ($e) { echo "H:", $e->getMessage(), "\n"; }); throw new Exception("plain");
