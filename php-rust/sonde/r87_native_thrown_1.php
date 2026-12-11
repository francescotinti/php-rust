<?php
function f() { array_map(function ($x) { return 1 % 0; }, [1]); } f();
