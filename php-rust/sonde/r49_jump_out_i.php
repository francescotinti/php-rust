<?php
while(1){ try { echo 1; } finally { try { break; } finally { echo 2; } } } echo 'x';
