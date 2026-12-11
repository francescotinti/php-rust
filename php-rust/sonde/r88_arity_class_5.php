<?php
try { define(); echo "#65 none\n"; } catch (Throwable $e) { echo "#65 ", get_class($e), ": ", $e->getMessage(), "\n"; }
try { constant(); echo "#66 none\n"; } catch (Throwable $e) { echo "#66 ", get_class($e), ": ", $e->getMessage(), "\n"; }
try { shell_exec(); echo "#67 none\n"; } catch (Throwable $e) { echo "#67 ", get_class($e), ": ", $e->getMessage(), "\n"; }
try { json_last_error(1); echo "#68 none\n"; } catch (Throwable $e) { echo "#68 ", get_class($e), ": ", $e->getMessage(), "\n"; }
try { json_last_error_msg(1); echo "#69 none\n"; } catch (Throwable $e) { echo "#69 ", get_class($e), ": ", $e->getMessage(), "\n"; }
try { date(); echo "#70 none\n"; } catch (Throwable $e) { echo "#70 ", get_class($e), ": ", $e->getMessage(), "\n"; }
try { strtotime(); echo "#71 none\n"; } catch (Throwable $e) { echo "#71 ", get_class($e), ": ", $e->getMessage(), "\n"; }
try { mb_strlen(); echo "#72 none\n"; } catch (Throwable $e) { echo "#72 ", get_class($e), ": ", $e->getMessage(), "\n"; }
try { mb_substr("a"); echo "#73 none\n"; } catch (Throwable $e) { echo "#73 ", get_class($e), ": ", $e->getMessage(), "\n"; }
try { pack(); echo "#74 none\n"; } catch (Throwable $e) { echo "#74 ", get_class($e), ": ", $e->getMessage(), "\n"; }
try { number_format(); echo "#75 none\n"; } catch (Throwable $e) { echo "#75 ", get_class($e), ": ", $e->getMessage(), "\n"; }
try { http_build_query(); echo "#76 none\n"; } catch (Throwable $e) { echo "#76 ", get_class($e), ": ", $e->getMessage(), "\n"; }
try { array_rand(); echo "#77 none\n"; } catch (Throwable $e) { echo "#77 ", get_class($e), ": ", $e->getMessage(), "\n"; }
