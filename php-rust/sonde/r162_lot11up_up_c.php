<?php
try { var_dump(+"abc"); } catch (TypeError $e) { echo $e->getMessage(), "\n"; } try { var_dump(+[]); } catch (TypeError $e) { echo $e->getMessage(), "\n"; } try { var_dump(+new stdClass); } catch (TypeError $e) { echo $e->getMessage(), "\n"; }
