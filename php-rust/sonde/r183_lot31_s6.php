<?php
function f(){ static $s="5"; settype($s,"int"); var_dump($s); } f(); f();
