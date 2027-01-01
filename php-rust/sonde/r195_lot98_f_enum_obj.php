<?php
enum E { case A; }
$e = E::A; var_dump(current($e), key($e));
