<?php
interface I { function f(); } class P { function f() {} } class B extends P implements I {} echo "x";
