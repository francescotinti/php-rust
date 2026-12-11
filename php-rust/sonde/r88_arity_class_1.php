<?php
try { gettype(); echo "#13 none\n"; } catch (Throwable $e) { echo "#13 ", get_class($e), ": ", $e->getMessage(), "\n"; }
try { is_int(); echo "#14 none\n"; } catch (Throwable $e) { echo "#14 ", get_class($e), ": ", $e->getMessage(), "\n"; }
try { chr(); echo "#15 none\n"; } catch (Throwable $e) { echo "#15 ", get_class($e), ": ", $e->getMessage(), "\n"; }
try { ord(); echo "#16 none\n"; } catch (Throwable $e) { echo "#16 ", get_class($e), ": ", $e->getMessage(), "\n"; }
try { abs(); echo "#17 none\n"; } catch (Throwable $e) { echo "#17 ", get_class($e), ": ", $e->getMessage(), "\n"; }
try { strlen(); echo "#18 none\n"; } catch (Throwable $e) { echo "#18 ", get_class($e), ": ", $e->getMessage(), "\n"; }
try { strval(); echo "#19 none\n"; } catch (Throwable $e) { echo "#19 ", get_class($e), ": ", $e->getMessage(), "\n"; }
try { strtolower(); echo "#20 none\n"; } catch (Throwable $e) { echo "#20 ", get_class($e), ": ", $e->getMessage(), "\n"; }
try { ucfirst(); echo "#21 none\n"; } catch (Throwable $e) { echo "#21 ", get_class($e), ": ", $e->getMessage(), "\n"; }
try { is_array(); echo "#22 none\n"; } catch (Throwable $e) { echo "#22 ", get_class($e), ": ", $e->getMessage(), "\n"; }
try { ctype_digit(); echo "#23 none\n"; } catch (Throwable $e) { echo "#23 ", get_class($e), ": ", $e->getMessage(), "\n"; }
try { base64_encode(); echo "#24 none\n"; } catch (Throwable $e) { echo "#24 ", get_class($e), ": ", $e->getMessage(), "\n"; }
try { serialize(); echo "#25 none\n"; } catch (Throwable $e) { echo "#25 ", get_class($e), ": ", $e->getMessage(), "\n"; }
