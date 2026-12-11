<?php
try { define(); echo "#52 none\n"; } catch (ArgumentCountError $e) { echo "#52 ", get_class($e), ": ", $e->getMessage(), "\n"; }
try { constant(); echo "#53 none\n"; } catch (ArgumentCountError $e) { echo "#53 ", get_class($e), ": ", $e->getMessage(), "\n"; }
try { shell_exec(); echo "#54 none\n"; } catch (ArgumentCountError $e) { echo "#54 ", get_class($e), ": ", $e->getMessage(), "\n"; }
try { json_last_error(1); echo "#55 none\n"; } catch (ArgumentCountError $e) { echo "#55 ", get_class($e), ": ", $e->getMessage(), "\n"; }
try { json_last_error_msg(1); echo "#56 none\n"; } catch (ArgumentCountError $e) { echo "#56 ", get_class($e), ": ", $e->getMessage(), "\n"; }
try { date(); echo "#57 none\n"; } catch (ArgumentCountError $e) { echo "#57 ", get_class($e), ": ", $e->getMessage(), "\n"; }
try { strtotime(); echo "#58 none\n"; } catch (ArgumentCountError $e) { echo "#58 ", get_class($e), ": ", $e->getMessage(), "\n"; }
try { mb_strlen(); echo "#59 none\n"; } catch (ArgumentCountError $e) { echo "#59 ", get_class($e), ": ", $e->getMessage(), "\n"; }
try { mb_substr("a"); echo "#60 none\n"; } catch (ArgumentCountError $e) { echo "#60 ", get_class($e), ": ", $e->getMessage(), "\n"; }
try { pack(); echo "#61 none\n"; } catch (ArgumentCountError $e) { echo "#61 ", get_class($e), ": ", $e->getMessage(), "\n"; }
try { number_format(); echo "#62 none\n"; } catch (ArgumentCountError $e) { echo "#62 ", get_class($e), ": ", $e->getMessage(), "\n"; }
try { http_build_query(); echo "#63 none\n"; } catch (ArgumentCountError $e) { echo "#63 ", get_class($e), ": ", $e->getMessage(), "\n"; }
try { array_rand(); echo "#64 none\n"; } catch (ArgumentCountError $e) { echo "#64 ", get_class($e), ": ", $e->getMessage(), "\n"; }
