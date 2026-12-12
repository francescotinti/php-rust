<?php
$wr = WeakReference::create(new stdClass); var_dump($wr->disallow); var_dump(isset($wr->disallow)); unset($wr->disallow);
