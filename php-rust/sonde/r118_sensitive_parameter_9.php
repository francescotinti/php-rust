<?php
function e2(#[SensitiveParameter] $p) { trigger_error("boom", E_USER_WARNING); } set_error_handler(function () { echo (new Exception)->getTraceAsString(), "\n"; return true; }); e2("hide");
