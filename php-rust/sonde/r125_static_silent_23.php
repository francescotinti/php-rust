<?php
enum E { case A; const X = 1; } var_dump(isset(E::$x), E::$x ?? "d"); interface I {} var_dump(isset(I::$x));
