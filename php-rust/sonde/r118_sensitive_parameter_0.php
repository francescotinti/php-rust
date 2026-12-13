<?php
function g(#[SensitiveParameter] $p, $q) { throw new Exception("e"); } try { g("secret", 2); } catch (Exception $e) { var_dump($e->getTrace()[0]["args"]); echo $e->getTraceAsString(), "\n"; }
