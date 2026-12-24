<?php
function f(){ var_dump($_SERVER); } unset($_SERVER); f(); var_dump(isset($_GET), is_array($_ENV));
