<?php
set_exception_handler(function ($e) { echo "H\n"; exit(5); }); function f() { throw new Error("deep"); } f();
