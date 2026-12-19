<?php
$a = 1; try { var_dump(settype($a, "resource")); } catch (Error $e) { echo get_class($e),": ",$e->getMessage()," "; } var_dump($a); try { var_dump(settype($a, "Resource")); } catch (Error $e) { echo get_class($e),": ",$e->getMessage()," "; } try { var_dump(settype($a, "foo")); } catch (Error $e) { echo get_class($e),": ",$e->getMessage()," "; }
