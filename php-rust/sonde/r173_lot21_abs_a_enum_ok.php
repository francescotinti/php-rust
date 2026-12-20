<?php
interface I { function f(); } enum E: int implements I { case A = 1; function f() {} } echo count(E::cases());
