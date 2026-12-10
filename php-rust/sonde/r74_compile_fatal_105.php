<?php
function n(): never { throw new Exception("x"); } try { n(); } catch (Exception $e) { echo "ok"; }
echo "Done\n";
