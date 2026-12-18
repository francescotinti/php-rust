<?php
class N {} try { include new N; } catch (Error $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } class X { function __toString(){ throw new Exception("boom"); } } try { include new X; } catch (Exception $e) { echo $e->getMessage(), "\n"; } var_dump(@include 5);
