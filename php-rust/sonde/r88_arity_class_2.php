<?php
try { array_search(); echo "#26 none\n"; } catch (ArgumentCountError $e) { echo "#26 ", get_class($e), ": ", $e->getMessage(), "\n"; }
try { in_array(1); echo "#27 none\n"; } catch (ArgumentCountError $e) { echo "#27 ", get_class($e), ": ", $e->getMessage(), "\n"; }
try { strpos("a"); echo "#28 none\n"; } catch (ArgumentCountError $e) { echo "#28 ", get_class($e), ": ", $e->getMessage(), "\n"; }
try { substr("a"); echo "#29 none\n"; } catch (ArgumentCountError $e) { echo "#29 ", get_class($e), ": ", $e->getMessage(), "\n"; }
try { explode(","); echo "#30 none\n"; } catch (ArgumentCountError $e) { echo "#30 ", get_class($e), ": ", $e->getMessage(), "\n"; }
try { str_replace(); echo "#31 none\n"; } catch (ArgumentCountError $e) { echo "#31 ", get_class($e), ": ", $e->getMessage(), "\n"; }
try { str_repeat("a"); echo "#32 none\n"; } catch (ArgumentCountError $e) { echo "#32 ", get_class($e), ": ", $e->getMessage(), "\n"; }
try { array_key_exists(1); echo "#33 none\n"; } catch (ArgumentCountError $e) { echo "#33 ", get_class($e), ": ", $e->getMessage(), "\n"; }
try { array_keys(); echo "#34 none\n"; } catch (ArgumentCountError $e) { echo "#34 ", get_class($e), ": ", $e->getMessage(), "\n"; }
try { count(); echo "#35 none\n"; } catch (ArgumentCountError $e) { echo "#35 ", get_class($e), ": ", $e->getMessage(), "\n"; }
try { implode(); echo "#36 none\n"; } catch (ArgumentCountError $e) { echo "#36 ", get_class($e), ": ", $e->getMessage(), "\n"; }
try { trim(); echo "#37 none\n"; } catch (ArgumentCountError $e) { echo "#37 ", get_class($e), ": ", $e->getMessage(), "\n"; }
try { var_dump(); echo "#38 none\n"; } catch (ArgumentCountError $e) { echo "#38 ", get_class($e), ": ", $e->getMessage(), "\n"; }
