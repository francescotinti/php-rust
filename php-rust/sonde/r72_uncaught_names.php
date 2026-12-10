<?php
function g(...$a) { throw new Exception("x"); } try { g(a: 1, b: "two"); } catch (Exception $e) { echo $e->getTraceAsString(), "\n"; var_dump($e->getTrace()[0]["args"]); } try { g(1, c: [2]); } catch (Exception $e) { echo $e->getTraceAsString(), "\n"; }
