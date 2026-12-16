<?php
$k = "nope"; var_dump(isset($$k) || ($$k ?? false)); var_dump(null === ($$k ?? null));
