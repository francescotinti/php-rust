<?php
enum Foo { case Bar; } try { $x = clone Foo::Bar; } catch (Error $e) { echo get_class($e),": ",$e->getMessage(),"\n"; }
