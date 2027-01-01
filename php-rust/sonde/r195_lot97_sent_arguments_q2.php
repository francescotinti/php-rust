<?php
class Q{function f(){$a=[&$this];$a[0]=5;var_dump(get_class($this),$a);g($this);var_dump(get_class($this));foreach([&$this] as &$z){$z=1;}var_dump(get_class($this));}} function g(&$r){$r=7;} (new Q)->f();
