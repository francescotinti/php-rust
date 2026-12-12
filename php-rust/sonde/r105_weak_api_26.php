<?php
try { unserialize('O:3:"PDO":0:{}'); } catch (Exception $e) { echo get_class($e), ":", $e->getMessage(), "\n"; } var_dump(unserialize('O:8:"stdClass":0:{}'));
