<?php
function f() { array_map(function ($x) { echo (new Exception)->getTraceAsString(), "\n"; }, [1]); } f();
