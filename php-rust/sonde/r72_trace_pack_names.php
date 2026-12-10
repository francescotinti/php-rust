<?php
function f(...$a){ var_dump((new Exception)->getTrace()[0]["args"]); echo (new Exception)->getTraceAsString(), "\n"; } f(1, bar: "x"); f(bar: "x", baz: [1]); f(1,2);
