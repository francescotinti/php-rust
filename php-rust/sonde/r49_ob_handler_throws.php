<?php
ob_start(function ($text) { fwrite(STDOUT, "Handler: " . $text); throw new Exception('test'); }, chunk_size: 10);
try { echo "Hello world!\n"; } catch (Throwable $e) { echo $e::class, ': ', $e->getMessage(), PHP_EOL; }
echo "After\n";
ob_end_flush();
ob_start(function ($text) { return strtoupper($text); }, 4);
echo "abcdef"; echo "gh";
ob_end_flush();
echo "\nend\n";
