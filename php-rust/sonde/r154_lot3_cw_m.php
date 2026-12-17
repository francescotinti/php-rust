<?php
interface X {} interface Y {} class Z implements X, Y {} function foo(X&Y $v = null) { var_dump($v); } foo(null); foo(new Z);
