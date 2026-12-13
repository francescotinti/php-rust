<?php
function g() { try { var_dump($this ?? "d"); } catch (Error $e) { echo $e->getMessage(); } } g();
