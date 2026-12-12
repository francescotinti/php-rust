<?php
function f() { throw new Exception("b", 0, new Exception("a")); } f();
