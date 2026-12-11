<?php
try { array_search(); echo "#39 none\n"; } catch (Throwable $e) { echo "#39 ", get_class($e), ": ", $e->getMessage(), "\n"; }
try { in_array(1); echo "#40 none\n"; } catch (Throwable $e) { echo "#40 ", get_class($e), ": ", $e->getMessage(), "\n"; }
try { strpos("a"); echo "#41 none\n"; } catch (Throwable $e) { echo "#41 ", get_class($e), ": ", $e->getMessage(), "\n"; }
try { substr("a"); echo "#42 none\n"; } catch (Throwable $e) { echo "#42 ", get_class($e), ": ", $e->getMessage(), "\n"; }
try { explode(","); echo "#43 none\n"; } catch (Throwable $e) { echo "#43 ", get_class($e), ": ", $e->getMessage(), "\n"; }
try { str_replace(); echo "#44 none\n"; } catch (Throwable $e) { echo "#44 ", get_class($e), ": ", $e->getMessage(), "\n"; }
try { str_repeat("a"); echo "#45 none\n"; } catch (Throwable $e) { echo "#45 ", get_class($e), ": ", $e->getMessage(), "\n"; }
try { array_key_exists(1); echo "#46 none\n"; } catch (Throwable $e) { echo "#46 ", get_class($e), ": ", $e->getMessage(), "\n"; }
try { array_keys(); echo "#47 none\n"; } catch (Throwable $e) { echo "#47 ", get_class($e), ": ", $e->getMessage(), "\n"; }
try { count(); echo "#48 none\n"; } catch (Throwable $e) { echo "#48 ", get_class($e), ": ", $e->getMessage(), "\n"; }
try { implode(); echo "#49 none\n"; } catch (Throwable $e) { echo "#49 ", get_class($e), ": ", $e->getMessage(), "\n"; }
try { trim(); echo "#50 none\n"; } catch (Throwable $e) { echo "#50 ", get_class($e), ": ", $e->getMessage(), "\n"; }
try { var_dump(); echo "#51 none\n"; } catch (Throwable $e) { echo "#51 ", get_class($e), ": ", $e->getMessage(), "\n"; }
