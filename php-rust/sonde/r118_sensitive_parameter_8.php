<?php
namespace App; use SensitiveParameter; function a(#[SensitiveParameter] $p) { return \debug_backtrace()[0]["args"][0]; } function b(#[\SensitiveParameter] $p) { return \debug_backtrace()[0]["args"][0]; } var_dump(a("x") instanceof \SensitiveParameterValue, b("y") instanceof \SensitiveParameterValue);
