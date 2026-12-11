<?php
class U {} set_error_handler(function ($n, $s) { echo "[E$n:$s]"; return true; }); $c = strlen(...); var_dump($c->call(new U, "abc")); var_dump($c->call(new U));
