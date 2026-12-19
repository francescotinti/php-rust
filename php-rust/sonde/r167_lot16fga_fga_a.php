<?php
function f(){ try { func_get_arg(-1); } catch (Error $e) { echo get_class($e),": ",$e->getMessage(),"\n"; } try { func_get_arg(5); } catch (Error $e) { echo get_class($e),": ",$e->getMessage(),"\n"; } } f(1);
