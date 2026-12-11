<?php
try { gettype(); echo "#0 none\n"; } catch (ArgumentCountError $e) { echo "#0 ", get_class($e), ": ", $e->getMessage(), "\n"; }
try { is_int(); echo "#1 none\n"; } catch (ArgumentCountError $e) { echo "#1 ", get_class($e), ": ", $e->getMessage(), "\n"; }
try { chr(); echo "#2 none\n"; } catch (ArgumentCountError $e) { echo "#2 ", get_class($e), ": ", $e->getMessage(), "\n"; }
try { ord(); echo "#3 none\n"; } catch (ArgumentCountError $e) { echo "#3 ", get_class($e), ": ", $e->getMessage(), "\n"; }
try { abs(); echo "#4 none\n"; } catch (ArgumentCountError $e) { echo "#4 ", get_class($e), ": ", $e->getMessage(), "\n"; }
try { strlen(); echo "#5 none\n"; } catch (ArgumentCountError $e) { echo "#5 ", get_class($e), ": ", $e->getMessage(), "\n"; }
try { strval(); echo "#6 none\n"; } catch (ArgumentCountError $e) { echo "#6 ", get_class($e), ": ", $e->getMessage(), "\n"; }
try { strtolower(); echo "#7 none\n"; } catch (ArgumentCountError $e) { echo "#7 ", get_class($e), ": ", $e->getMessage(), "\n"; }
try { ucfirst(); echo "#8 none\n"; } catch (ArgumentCountError $e) { echo "#8 ", get_class($e), ": ", $e->getMessage(), "\n"; }
try { is_array(); echo "#9 none\n"; } catch (ArgumentCountError $e) { echo "#9 ", get_class($e), ": ", $e->getMessage(), "\n"; }
try { ctype_digit(); echo "#10 none\n"; } catch (ArgumentCountError $e) { echo "#10 ", get_class($e), ": ", $e->getMessage(), "\n"; }
try { base64_encode(); echo "#11 none\n"; } catch (ArgumentCountError $e) { echo "#11 ", get_class($e), ": ", $e->getMessage(), "\n"; }
try { serialize(); echo "#12 none\n"; } catch (ArgumentCountError $e) { echo "#12 ", get_class($e), ": ", $e->getMessage(), "\n"; }
