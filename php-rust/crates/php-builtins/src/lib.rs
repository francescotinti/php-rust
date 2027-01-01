//! PHP builtin functions (Tier 1 nucleus, plan step 5).
//!
//! Each builtin has the [`php_runtime::BuiltinFn`] signature and is registered
//! by name in [`registry`]. The evaluator dispatches to them through the
//! injected registry (see `php_runtime::builtin`), so this crate depends on
//! php-runtime, not the other way around.
//!
//! Scope: `var_dump`, `strlen`, `gettype`, the `is_*` predicate family, and the
//! `*val` cast helpers. Frequency-driven expansion (implode, count, substr,
//! sprintf, array_*) is step 10.

mod array;
mod bcmath;
mod php_round;
mod crypto;
mod csv;
mod ctype;
mod curl;
mod date;
mod dateparse;
mod encoding;
mod env;
mod html;
mod idn;
mod ini;
mod file;
mod realpath_cache;
mod format;
mod http_timeout; // §3.39 (S-189): http:// wrapper timeout (context `timeout` / default 60 s)
mod exif;
mod fileinfo;
mod gmp;
mod grapheme;
mod image;
mod json;
mod math;
mod random_engine;
mod mbstring;
mod net;
mod openssl;
mod pack;
mod pcntl;
mod posix;
mod search;
mod serialize;
mod stream_put;
mod string;
mod url;
mod var;
mod zlib;
pub(crate) use var::*;

use std::rc::Rc;

use php_runtime::{Builtin, Ctx, Registry};
use php_types::{
    convert, dtoa, numstr, Closure, ClosureRender, Diag, Diags, Key, PhpArray, PhpError, PhpStr,
    PropVis, Zval,
};

/// PHP 8.1 deprecation for `null` passed to a non-nullable scalar parameter of
/// an internal function (weak mode; Zend/zend_api.c `zend_null_arg_deprecated`).
/// Call before coercing the argument; parameters are 1-based like the message.
pub(crate) fn null_arg_deprecation(
    ctx: &mut Ctx,
    v: &Zval,
    fname: &str,
    n: usize,
    pname: &str,
    ptype: &str,
) {
    let is_null = match v {
        Zval::Null => true,
        Zval::Ref(c) => matches!(&*c.borrow(), Zval::Null),
        _ => false,
    };
    if is_null {
        ctx.diags.push(Diag::Deprecated(format!(
            "{fname}(): Passing null to parameter #{n} (${pname}) of type {ptype} is deprecated"
        )));
    }
}

/// Build the Tier 1 builtin registry.
pub fn registry() -> Registry {
    let mut r = Registry::default();
    let mut add = |name: &[u8], f: php_runtime::BuiltinFn| {
        r.insert(name.to_vec(), Builtin::Value(f));
    };
    add(b"count", array::count);
    add(b"sizeof", array::count);
    add(b"date", date::date);
    add(b"gmdate", date::gmdate);
    add(b"strftime", date::strftime);
    add(b"gmstrftime", date::gmstrftime);
    add(b"idate", date::idate);
    add(b"ip2long", net::ip2long);
    add(b"long2ip", net::long2ip);
    add(b"inet_pton", net::inet_pton);
    add(b"inet_ntop", net::inet_ntop);
    add(b"gethostbyname", net::gethostbyname);
    add(b"gethostbynamel", net::gethostbynamel);
    add(b"gethostbyaddr", net::gethostbyaddr);
    add(b"bcadd", bcmath::bcadd);
    add(b"bcsub", bcmath::bcsub);
    add(b"bcmul", bcmath::bcmul);
    add(b"bcdiv", bcmath::bcdiv);
    add(b"bcmod", bcmath::bcmod);
    add(b"bcdivmod", bcmath::bcdivmod);
    add(b"bcpow", bcmath::bcpow);
    add(b"bcpowmod", bcmath::bcpowmod);
    add(b"bcsqrt", bcmath::bcsqrt);
    add(b"bccomp", bcmath::bccomp);
    add(b"bcscale", bcmath::bcscale);
    add(b"bcfloor", bcmath::bcfloor);
    add(b"bcceil", bcmath::bcceil);
    add(b"bcround", bcmath::bcround);
    // gmp low-level primitives (the `GMP` class + gmp_* wrappers live in the prelude).
    add(b"_gmp_parse", gmp::parse);
    add(b"_gmp_strval", gmp::strval);
    add(b"_gmp_intval", gmp::intval);
    add(b"_gmp_cmp", gmp::cmp);
    add(b"_gmp_sign", gmp::sign);
    add(b"_gmp_divq", gmp::divq);
    add(b"_gmp_divr", gmp::divr);
    add(b"_gmp_divqr", gmp::divqr);
    add(b"_gmp_mod", gmp::modulo);
    add(b"_gmp_bin", gmp::bin);
    add(b"_gmp_un", gmp::un);
    add(b"_gmp_powm", gmp::powm);
    add(b"_gmp_gcdext", gmp::gcdext);
    add(b"_gmp_invert", gmp::invert);
    add(b"_gmp_root", gmp::root);
    add(b"_gmp_rootrem", gmp::rootrem);
    add(b"_gmp_sqrtrem", gmp::sqrtrem);
    add(b"_gmp_fact", gmp::fact);
    add(b"_gmp_binomial", gmp::binomial);
    add(b"_gmp_probprime", gmp::probprime);
    add(b"_gmp_nextprime", gmp::nextprime);
    add(b"_gmp_kronecker", gmp::kronecker);
    add(b"_gmp_perfsquare", gmp::perfsquare);
    add(b"_gmp_perfpower", gmp::perfpower);
    add(b"_gmp_setbit", gmp::setbit);
    add(b"_gmp_testbit", gmp::testbit);
    add(b"_gmp_scan0", gmp::scan0);
    add(b"_gmp_scan1", gmp::scan1);
    add(b"_gmp_popcount", gmp::popcount);
    add(b"_gmp_hamdist", gmp::hamdist);
    add(b"date_parse", dateparse::date_parse);
    add(b"mktime", date::mktime);
    add(b"gmmktime", date::gmmktime);
    add(b"checkdate", date::checkdate);
    add(b"strtotime", date::strtotime);
    add(b"time", date::time);
    add(b"microtime", date::microtime);
    add(b"hrtime", date::hrtime);
    add(b"getrusage", date::getrusage);
    add(b"date_default_timezone_set", date::date_default_timezone_set);
    add(b"date_default_timezone_get", date::date_default_timezone_get);
    add(b"getdate", date::getdate);
    add(b"localtime", date::localtime);
    add(b"__compile_deprecated", env::__compile_deprecated);
    add(b"__interval_parse", date::__interval_parse);
    add(b"__interval_from_date_string", date::__interval_from_date_string);
    add(b"__date_diff", date::__date_diff);
    add(b"__interval_format", date::__interval_format);
    add(b"__date_from_format", date::__date_from_format);
    add(b"__date_get_last_errors", date::__date_get_last_errors);
    add(b"__tz_offset", date::__tz_offset);
    add(b"__tz_wall_ts", date::__tz_wall_ts);
    add(b"__tz_transition", date::__tz_transition);
    add(b"__tz_transitions", date::__tz_transitions);
    add(b"__strtotime_tz", date::__strtotime_tz);
    add(b"json_encode", json::json_encode);
    // ext/curl easy-handle facade (curl.rs); the curl_* PHP surface is prelude
    // functions wrapping these id-keyed hosts around the CurlHandle class.
    add(b"__curl_init", curl::__curl_init);
    add(b"__curl_setopt", curl::__curl_setopt);
    add(b"__curl_exec", curl::__curl_exec);
    add(b"__curl_set_cb_error", curl::__curl_set_cb_error);
    add(b"__curl_errno", curl::__curl_errno);
    add(b"__curl_error", curl::__curl_error);
    add(b"__curl_reset", curl::__curl_reset);
    add(b"__curl_getinfo", curl::__curl_getinfo);
    add(b"curl_strerror", curl::curl_strerror);
    add(b"curl_close", curl::curl_close);
    add(b"posix_getpid", env::posix_getpid);
    add(b"pcntl_fork", pcntl::pcntl_fork);
    add(b"pcntl_alarm", pcntl::pcntl_alarm);
    add(b"pcntl_wifexited", pcntl::pcntl_wifexited);
    add(b"pcntl_wifstopped", pcntl::pcntl_wifstopped);
    add(b"pcntl_wifsignaled", pcntl::pcntl_wifsignaled);
    add(b"pcntl_wexitstatus", pcntl::pcntl_wexitstatus);
    add(b"pcntl_wtermsig", pcntl::pcntl_wtermsig);
    add(b"pcntl_wstopsig", pcntl::pcntl_wstopsig);
    add(b"pcntl_exec", pcntl::pcntl_exec);
    add(b"pcntl_get_last_error", pcntl::pcntl_get_last_error);
    add(b"pcntl_strerror", pcntl::pcntl_strerror);
    add(b"pcntl_getpriority", pcntl::pcntl_getpriority);
    add(b"pcntl_setpriority", pcntl::pcntl_setpriority);
    add(b"pcntl_errno", pcntl::pcntl_get_last_error);
    add(b"pcntl_wifcontinued", pcntl::pcntl_wifcontinued);
    add(b"posix_getppid", posix::posix_getppid);
    add(b"posix_getuid", posix::posix_getuid);
    add(b"posix_getgid", posix::posix_getgid);
    add(b"posix_getegid", posix::posix_getegid);
    add(b"posix_getpgrp", posix::posix_getpgrp);
    add(b"posix_setsid", posix::posix_setsid);
    add(b"posix_setuid", posix::posix_setuid);
    add(b"posix_setgid", posix::posix_setgid);
    add(b"posix_seteuid", posix::posix_seteuid);
    add(b"posix_setegid", posix::posix_setegid);
    add(b"posix_getgroups", posix::posix_getgroups);
    add(b"posix_getlogin", posix::posix_getlogin);
    add(b"posix_setpgid", posix::posix_setpgid);
    add(b"posix_getpgid", posix::posix_getpgid);
    add(b"posix_getsid", posix::posix_getsid);
    add(b"posix_uname", posix::posix_uname);
    add(b"posix_times", posix::posix_times);
    add(b"posix_ctermid", posix::posix_ctermid);
    add(b"posix_ttyname", posix::posix_ttyname);
    add(b"posix_isatty", posix::posix_isatty);
    add(b"posix_getcwd", posix::posix_getcwd);
    add(b"posix_mkfifo", posix::posix_mkfifo);
    add(b"posix_mknod", posix::posix_mknod);
    add(b"posix_access", posix::posix_access);
    add(b"posix_getgrnam", posix::posix_getgrnam);
    add(b"posix_getgrgid", posix::posix_getgrgid);
    add(b"posix_getpwnam", posix::posix_getpwnam);
    add(b"posix_getpwuid", posix::posix_getpwuid);
    add(b"posix_getrlimit", posix::posix_getrlimit);
    add(b"posix_setrlimit", posix::posix_setrlimit);
    add(b"posix_get_last_error", posix::posix_get_last_error);
    add(b"posix_strerror", posix::posix_strerror);
    add(b"posix_initgroups", posix::posix_initgroups);
    add(b"posix_sysconf", posix::posix_sysconf);
    add(b"posix_pathconf", posix::posix_pathconf);
    add(b"posix_fpathconf", posix::posix_fpathconf);
    add(b"posix_errno", posix::posix_get_last_error);
    add(b"strpbrk", string::strpbrk);
    add(b"escapeshellarg", string::escapeshellarg);
    add(b"escapeshellcmd", string::escapeshellcmd);
    // Hashing / encoding builtins (step 62).
    add(b"base64_encode", encoding::base64_encode);
    add(b"base64_decode", encoding::base64_decode);
    add(b"md5", encoding::md5);
    add(b"md5_file", encoding::md5_file);
    add(b"quoted_printable_encode", encoding::quoted_printable_encode);
    add(b"quoted_printable_decode", encoding::quoted_printable_decode);
    add(b"iconv_mime_decode", encoding::iconv_mime_decode);
    add(b"iconv_mime_decode_headers", encoding::iconv_mime_decode_headers);
    add(b"utf8_encode", encoding::utf8_encode);
    add(b"utf8_decode", encoding::utf8_decode);
    add(b"sha1", encoding::sha1);
    add(b"sha1_file", encoding::sha1_file);
    add(b"crc32", encoding::crc32);
    add(b"hash", encoding::hash);
    add(b"hash_equals", encoding::hash_equals);
    add(b"hash_hmac", encoding::hash_hmac);
    add(b"pack", pack::pack);
    add(b"unpack", pack::unpack);
    add(b"crypt", crypto::crypt);
    add(b"password_hash", crypto::password_hash);
    add(b"password_verify", crypto::password_verify);
    add(b"password_get_info", crypto::password_get_info);
    add(b"password_needs_rehash", crypto::password_needs_rehash);
    add(b"password_algos", crypto::password_algos);
    // File / stream builtins (step 51; `fopen` is evaluator-dispatched).
    add(b"fread", file::fread);
    add(b"fwrite", file::fwrite);
    add(b"stream_isatty", file::stream_isatty);
    add(b"stream_set_blocking", file::stream_set_blocking);
    add(b"set_socket_blocking", file::stream_set_blocking); // legacy alias
    add(b"fputs", file::fwrite);
    add(b"fclose", file::fclose);
    add(b"chown", file::chown);
    add(b"chgrp", file::chgrp);
    add(b"lchown", file::lchown);
    add(b"lchgrp", file::lchgrp);
    add(b"fgets", file::fgets);
    add(b"fgetc", file::fgetc);
    add(b"feof", file::feof);
    add(b"fseek", file::fseek);
    add(b"ftell", file::ftell);
    add(b"rewind", file::rewind);
    add(b"fflush", file::fflush);
    add(b"flock", file::flock);
    add(b"file_get_contents", file::file_get_contents);
    add(b"php_strip_whitespace", file::php_strip_whitespace);
    add(b"http_get_last_response_headers", file::http_get_last_response_headers);
    add(b"http_clear_last_response_headers", file::http_clear_last_response_headers);
    add(b"file_put_contents", file::file_put_contents);
    add(b"error_log", file::error_log);
    add(b"getimagesize", image::getimagesize);
    add(b"getimagesizefromstring", image::getimagesizefromstring);
    add(b"image_type_to_mime_type", image::image_type_to_mime_type);
    add(b"image_type_to_extension", image::image_type_to_extension);
    add(b"__getimagesize_info", image::getimagesize_info);
    add(b"__getimagesizefromstring_info", image::getimagesizefromstring_info);
    add(b"exif_imagetype", exif::exif_imagetype);
    add(b"exif_read_data", exif::exif_read_data);
    // ext/fileinfo's detector core: the finfo class and the procedural API
    // live in prelude_fileinfo.php and delegate here (all I/O PHP-side).
    add(b"__finfo_detect", fileinfo::finfo_detect);
    // VM-internal twins for userland-wrapper URLs (the VM reads the stream
    // and hands the bytes over — see Vm::user_wrapper_path_op).
    add(b"__exif_imagetype_bytes", exif::exif_imagetype_bytes);
    add(b"__exif_read_data_bytes", exif::exif_read_data_bytes);
    add(b"iptcparse", exif::iptcparse);
    add(b"file", file::file);
    add(b"readfile", file::readfile);
    add(b"fpassthru", file::fpassthru);
    add(b"stream_get_contents", file::stream_get_contents);
    add(b"stream_copy_to_stream", file::stream_copy_to_stream);
    add(b"ftruncate", file::ftruncate);
    add(b"getenv", file::getenv);
    add(b"putenv", file::putenv);
    add(b"disk_free_space", file::disk_free_space);
    add(b"diskfreespace", file::disk_free_space); // legacy alias
    add(b"disk_total_space", file::disk_total_space);
    // Filesystem predicates / operations (step 52).
    add(b"basename", file::basename);
    add(b"dirname", file::dirname);
    add(b"pathinfo", file::pathinfo);
    add(b"file_exists", file::file_exists);
    add(b"is_file", file::is_file);
    add(b"is_uploaded_file", file::is_uploaded_file);
    add(b"move_uploaded_file", file::move_uploaded_file);
    add(b"is_dir", file::is_dir);
    add(b"is_link", file::is_link);
    add(b"is_readable", file::is_readable);
    add(b"is_writable", file::is_writable);
    add(b"is_writeable", file::is_writable);
    add(b"is_executable", file::is_executable);
    add(b"filetype", file::filetype);
    add(b"realpath", realpath_cache::realpath);
    add(b"getcwd", file::getcwd);
    add(b"chdir", realpath_cache::chdir);
    add(b"sys_get_temp_dir", file::sys_get_temp_dir);
    add(b"clearstatcache", realpath_cache::clearstatcache);
    add(b"stat", file::stat);
    add(b"lstat", file::lstat);
    add(b"fstat", file::fstat);
    add(b"filesize", file::filesize);
    add(b"filemtime", file::filemtime);
    add(b"fileatime", file::fileatime);
    add(b"filectime", file::filectime);
    add(b"fileperms", file::fileperms);
    add(b"fileinode", file::fileinode);
    add(b"fileowner", file::fileowner);
    add(b"filegroup", file::filegroup);
    add(b"unlink", realpath_cache::unlink);
    add(b"mkdir", file::mkdir);
    add(b"rmdir", realpath_cache::rmdir);
    add(b"rename", realpath_cache::rename);
    add(b"copy", file::copy);
    add(b"touch", file::touch);
    add(b"symlink", file::symlink);
    add(b"link", file::link);
    add(b"readlink", file::readlink);
    add(b"chmod", file::chmod);
    add(b"scandir", file::scandir);
    add(b"glob", file::glob);
    add(b"tempnam", file::tempnam);
    add(b"get_resource_type", file::get_resource_type);
    add(b"readdir", file::readdir);
    add(b"closedir", file::closedir);
    add(b"rewinddir", file::rewinddir);
    add(b"fprintf", file::fprintf);
    add(b"vfprintf", file::vfprintf);
    add(b"array_keys", array::array_keys);
    add(b"array_values", array::array_values);
    add(b"in_array", array::in_array);
    add(b"array_merge", array::array_merge);
    add(b"array_replace", array::array_replace);
    add(b"array_replace_recursive", array::array_replace_recursive);
    add(b"range", array::range);
    add(b"array_slice", array::array_slice);
    add(b"__array_slice_sent", array::array_slice_sent);
    add(b"array_reverse", array::array_reverse);
    add(b"array_unique", array::array_unique);
    add(b"array_sum", array::array_sum);
    add(b"array_key_exists", array::array_key_exists);
    add(b"key_exists", array::array_key_exists);
    add(b"array_search", array::array_search);
    add(b"array_fill", array::array_fill);
    add(b"array_fill_keys", array::array_fill_keys);
    add(b"array_chunk", array::array_chunk);
    add(b"array_merge_recursive", array::array_merge_recursive);
    add(b"hash_algos", encoding::hash_algos);
    add(b"hash_hmac_algos", encoding::hash_hmac_algos);
    add(b"stream_get_wrappers", encoding::stream_get_wrappers);
    // ext/zlib string (de)compression (system zlib via php_types::zlibio,
    // byte-identical).
    add(b"gzdeflate", zlib::gzdeflate);
    add(b"gzinflate", zlib::gzinflate);
    add(b"gzcompress", zlib::gzcompress);
    add(b"gzuncompress", zlib::gzuncompress);
    add(b"gzencode", zlib::gzencode);
    add(b"gzdecode", zlib::gzdecode);
    add(b"zlib_encode", zlib::zlib_encode);
    add(b"zlib_decode", zlib::zlib_decode);
    add(b"zlib_get_coding_type", zlib::zlib_get_coding_type);
    add(b"gzfile", zlib::gzfile);
    add(b"readgzfile", zlib::readgzfile);
    // gz stream ops: a gz stream is an ordinary stream resource (gzopen decodes
    // up front / GzFile buffers writes), so these are the file ops under their
    // zlib aliases — wrapped so their errors carry the gz name ("gzread(): …").
    add(b"gzread", zlib::gzread);
    add(b"gzwrite", zlib::gzwrite);
    add(b"gzputs", zlib::gzputs);
    add(b"gzclose", zlib::gzclose);
    add(b"gzgets", zlib::gzgets);
    add(b"gzgetc", zlib::gzgetc);
    add(b"gzeof", zlib::gzeof);
    add(b"gzrewind", zlib::gzrewind);
    add(b"gztell", zlib::gztell);
    add(b"gzseek", zlib::gzseek);
    add(b"gzpassthru", zlib::gzpassthru);
    add(b"stream_filter_remove", file::stream_filter_remove);
    // Incremental contexts behind the prelude deflate_init/inflate_init family.
    add(b"__deflate_init", zlib::__deflate_init);
    add(b"__inflate_init", zlib::__inflate_init);
    add(b"__deflate_add", zlib::__deflate_add);
    add(b"__inflate_add", zlib::__inflate_add);
    add(b"__inflate_get_status", zlib::__inflate_get_status);
    add(b"__inflate_get_read_len", zlib::__inflate_get_read_len);
    add(b"array_flip", array::array_flip);
    add(b"array_change_key_case", array::array_change_key_case);
    add(b"array_count_values", array::array_count_values);
    add(b"array_combine", array::array_combine);
    add(b"array_pad", array::array_pad);
    add(b"array_product", array::array_product);
    add(b"array_is_list", array::array_is_list);
    add(b"array_key_first", array::array_key_first);
    add(b"array_key_last", array::array_key_last);
    add(b"array_first", array::array_first);
    add(b"array_last", array::array_last);
    add(b"array_diff", array::array_diff);
    add(b"array_intersect", array::array_intersect);
    add(b"array_diff_key", array::array_diff_key);
    add(b"array_intersect_key", array::array_intersect_key);
    add(b"array_diff_assoc", array::array_diff_assoc);
    add(b"array_intersect_assoc", array::array_intersect_assoc);
    add(b"array_column", array::array_column);
    add(b"array_rand", array::array_rand);
    add(b"implode", string::implode);
    add(b"join", string::implode);
    add(b"explode", string::explode);
    add(b"strcmp", string::strcmp);
    add(b"strncmp", string::strncmp);
    add(b"strcasecmp", string::strcasecmp);
    add(b"strncasecmp", string::strncasecmp);
    add(b"strnatcmp", string::strnatcmp);
    add(b"strnatcasecmp", string::strnatcasecmp);
    add(b"ctype_alnum", ctype::ctype_alnum);
    add(b"ctype_alpha", ctype::ctype_alpha);
    add(b"ctype_cntrl", ctype::ctype_cntrl);
    add(b"ctype_digit", ctype::ctype_digit);
    add(b"ctype_lower", ctype::ctype_lower);
    add(b"ctype_graph", ctype::ctype_graph);
    add(b"ctype_print", ctype::ctype_print);
    add(b"ctype_punct", ctype::ctype_punct);
    add(b"ctype_space", ctype::ctype_space);
    add(b"ctype_upper", ctype::ctype_upper);
    add(b"ctype_xdigit", ctype::ctype_xdigit);
    add(b"substr", string::substr);
    add(b"strpos", string::strpos);
    add(b"strrpos", string::strrpos);
    add(b"stripos", string::stripos);
    add(b"strripos", string::strripos);
    add(b"strspn", string::strspn);
    add(b"strcspn", string::strcspn);
    add(b"strtr", string::strtr);
    add(b"chunk_split", string::chunk_split);
    add(b"strip_tags", string::strip_tags);
    add(b"quotemeta", string::quotemeta);
    add(b"soundex", string::soundex);
    add(b"metaphone", string::metaphone);
    add(b"convert_uuencode", encoding::convert_uuencode);
    add(b"convert_uudecode", encoding::convert_uudecode);
    add(b"levenshtein", string::levenshtein);
    add(b"strstr", string::strstr);
    add(b"strchr", string::strstr);
    add(b"stristr", string::stristr);
    add(b"strrchr", string::strrchr);
    add(b"bin2hex", string::bin2hex);
    add(b"hex2bin", string::hex2bin);
    add(b"random_bytes", string::random_bytes);
    add(b"addcslashes", string::addcslashes);
    add(b"addslashes", string::addslashes);
    add(b"stripslashes", string::stripslashes);
    add(b"stripcslashes", string::stripcslashes);
    add(b"substr_replace", string::substr_replace);
    add(b"nl2br", string::nl2br);
    add(b"wordwrap", string::wordwrap);
    add(b"htmlspecialchars", html::htmlspecialchars);
    add(b"idn_to_ascii", idn::idn_to_ascii);
    add(b"normalizer_normalize", idn::normalizer_normalize);
    add(b"normalizer_is_normalized", idn::normalizer_is_normalized);
    add(b"idn_to_utf8", idn::idn_to_utf8);
    add(b"htmlspecialchars_decode", html::htmlspecialchars_decode);
    add(b"htmlentities", html::htmlentities);
    add(b"html_entity_decode", html::html_entity_decode);
    add(b"str_getcsv", csv::str_getcsv);
    add(b"fgetcsv", file::fgetcsv);
    add(b"fputcsv", file::fputcsv);
    add(b"str_replace", string::str_replace);
    add(b"str_ireplace", string::str_ireplace);
    add(b"strtoupper", string::strtoupper);
    add(b"strtolower", string::strtolower);
    add(b"ucfirst", string::ucfirst);
    add(b"lcfirst", string::lcfirst);
    add(b"ucwords", string::ucwords);
    add(b"str_repeat", string::str_repeat);
    add(b"str_pad", string::str_pad);
    add(b"chr", string::chr);
    add(b"ord", string::ord);
    add(b"trim", string::trim);
    add(b"ltrim", string::ltrim);
    add(b"rtrim", string::rtrim);
    add(b"chop", string::rtrim);
    add(b"ini_parse_quantity", ini::ini_parse_quantity);
    add(b"__ini_parse_uquantity", ini::ini_parse_uquantity);
    add(b"strrev", string::strrev);
    add(b"str_rot13", string::str_rot13);
    add(b"str_contains", string::str_contains);
    add(b"str_starts_with", string::str_starts_with);
    add(b"str_ends_with", string::str_ends_with);
    add(b"str_split", string::str_split);
    add(b"str_shuffle", string::str_shuffle);
    add(b"substr_count", string::substr_count);
    add(b"substr_compare", string::substr_compare);
    add(b"str_increment", string::str_increment);
    add(b"str_decrement", string::str_decrement);
    add(b"count_chars", string::count_chars);
    add(b"str_word_count", string::str_word_count);
    add(b"mb_strlen", mbstring::mb_strlen);
    add(b"mb_substr", mbstring::mb_substr);
    add(b"mb_str_split", mbstring::mb_str_split);
    add(b"mb_strtoupper", mbstring::mb_strtoupper);
    add(b"mb_strtolower", mbstring::mb_strtolower);
    add(b"mb_convert_case", mbstring::mb_convert_case);
    add(b"mb_ucfirst", mbstring::mb_ucfirst);
    add(b"mb_lcfirst", mbstring::mb_lcfirst);
    add(b"mb_strpos", mbstring::mb_strpos);
    add(b"mb_stripos", mbstring::mb_stripos);
    add(b"mb_strrpos", mbstring::mb_strrpos);
    add(b"mb_strripos", mbstring::mb_strripos);
    add(b"mb_strstr", mbstring::mb_strstr);
    add(b"mb_stristr", mbstring::mb_stristr);
    add(b"mb_strrchr", mbstring::mb_strrchr);
    add(b"mb_strrichr", mbstring::mb_strrichr);
    add(b"mb_substr_count", mbstring::mb_substr_count);
    add(b"mb_ord", mbstring::mb_ord);
    add(b"mb_chr", mbstring::mb_chr);
    add(b"mb_str_pad", mbstring::mb_str_pad);
    add(b"mb_trim", mbstring::mb_trim);
    add(b"mb_ltrim", mbstring::mb_ltrim);
    add(b"mb_rtrim", mbstring::mb_rtrim);
    add(b"mb_check_encoding", mbstring::mb_check_encoding);
    add(b"mb_list_encodings", mbstring::mb_list_encodings);
    add(b"mb_substitute_character", mbstring::mb_substitute_character);
    add(b"mb_scrub", mbstring::mb_scrub);
    add(b"mb_strwidth", mbstring::mb_strwidth);
    add(b"mb_strimwidth", mbstring::mb_strimwidth);
    add(b"mb_strcut", mbstring::mb_strcut);
    add(b"mb_convert_encoding", mbstring::mb_convert_encoding);
    add(b"iconv", mbstring::iconv);
    add(b"mb_detect_encoding", mbstring::mb_detect_encoding);
    add(b"mb_detect_order", mbstring::mb_detect_order);
    add(b"mb_internal_encoding", mbstring::mb_internal_encoding);
    add(b"mb_encode_numericentity", mbstring::mb_encode_numericentity);
    add(b"mb_decode_numericentity", mbstring::mb_decode_numericentity);
    add(b"grapheme_strlen", grapheme::grapheme_strlen);
    add(b"grapheme_substr", grapheme::grapheme_substr);
    add(b"grapheme_str_split", grapheme::grapheme_str_split);
    add(b"grapheme_strpos", grapheme::grapheme_strpos);
    add(b"grapheme_stripos", grapheme::grapheme_stripos);
    add(b"grapheme_strrpos", grapheme::grapheme_strrpos);
    add(b"grapheme_strripos", grapheme::grapheme_strripos);
    add(b"grapheme_strstr", grapheme::grapheme_strstr);
    add(b"grapheme_stristr", grapheme::grapheme_stristr);
    add(b"grapheme_levenshtein", grapheme::grapheme_levenshtein);
    add(b"number_format", string::number_format);
    add(b"version_compare", string::version_compare);
    add(b"openssl_x509_parse", openssl::openssl_x509_parse);
    add(b"parse_url", url::parse_url);
    add(b"urlencode", url::urlencode);
    add(b"urldecode", url::urldecode);
    add(b"rawurlencode", url::rawurlencode);
    add(b"rawurldecode", url::rawurldecode);
    add(b"http_build_query", url::http_build_query);
    add(b"sprintf", format::sprintf);
    add(b"printf", format::printf);
    add(b"vsprintf", format::vsprintf);
    add(b"vprintf", format::vprintf);
    add(b"abs", math::abs);
    add(b"sin", math::sin);
    add(b"cos", math::cos);
    add(b"tan", math::tan);
    add(b"asin", math::asin);
    add(b"acos", math::acos);
    add(b"atan", math::atan);
    add(b"atan2", math::atan2);
    add(b"sinh", math::sinh);
    add(b"cosh", math::cosh);
    add(b"tanh", math::tanh);
    add(b"asinh", math::asinh);
    add(b"acosh", math::acosh);
    add(b"atanh", math::atanh);
    add(b"exp", math::exp);
    add(b"expm1", math::exp_m1);
    add(b"log", math::log);
    add(b"log10", math::log10);
    add(b"log1p", math::ln_1p);
    add(b"hypot", math::hypot);
    add(b"fmod", math::fmod);
    add(b"deg2rad", math::deg2rad);
    add(b"rad2deg", math::rad2deg);
    add(b"pi", math::pi);
    add(b"is_nan", math::is_nan);
    add(b"is_finite", math::is_finite);
    add(b"is_infinite", math::is_infinite);
    add(b"mt_rand", math::mt_rand);
    add(b"rand", math::rand);
    add(b"__rng_seed", random_engine::rng_seed);
    add(b"__rng_next", random_engine::rng_next);
    add(b"__rng_jump", random_engine::rng_jump);
    add(b"__rng_export", random_engine::rng_export);
    add(b"__rng_import", random_engine::rng_import);
    add(b"__rng_reduce", random_engine::rng_reduce);
    add(b"__rng_wrap", random_engine::rng_wrap);
    add(b"__rng_badscale", random_engine::rng_badscale);
    add(b"__rng_gamma_max", random_engine::rng_gamma_max);
    add(b"__rng_gamma", random_engine::rng_gamma);
    add(b"mt_srand", math::mt_srand);
    add(b"srand", math::mt_srand);
    add(b"mt_getrandmax", math::mt_getrandmax);
    add(b"getrandmax", math::mt_getrandmax);
    add(b"gethostname", env::gethostname);
    add(b"sys_getloadavg", env::sys_getloadavg);
    add(b"php_uname", env::php_uname);
    add(b"usleep", env::usleep);
    add(b"time_nanosleep", env::time_nanosleep);
    add(b"sleep", env::sleep);
    add(b"uniqid", env::uniqid);
    add(b"max", math::max);
    add(b"min", math::min);
    add(b"intdiv", math::intdiv);
    add(b"dechex", math::dechex);
    add(b"base_convert", math::base_convert);
    add(b"decoct", math::decoct);
    add(b"decbin", math::decbin);
    add(b"hexdec", math::hexdec);
    add(b"octdec", math::octdec);
    add(b"bindec", math::bindec);
    add(b"fdiv", math::fdiv);
    add(b"fpow", math::fpow);
    add(b"pow", math::pow);
    add(b"sqrt", math::sqrt);
    add(b"floor", math::floor);
    add(b"ceil", math::ceil);
    add(b"round", math::round);
    add(b"var_dump", var_dump);
    add(b"var_export", var_export);
    add(b"serialize", serialize::serialize);
    add(b"strlen", strlen);
    add(b"gettype", gettype);
    add(b"is_int", is_int);
    add(b"is_integer", is_int);
    add(b"is_long", is_int);
    add(b"is_float", is_float);
    add(b"is_double", is_float);
    add(b"is_string", is_string);
    add(b"is_bool", is_bool);
    add(b"is_null", is_null);
    add(b"is_array", is_array);
    add(b"is_object", is_object);
    add(b"is_resource", is_resource);
    add(b"is_scalar", is_scalar);
    add(b"is_numeric", is_numeric);
    add(b"intval", intval);
    add(b"floatval", floatval);
    add(b"doubleval", floatval);
    add(b"strval", strval);
    add(b"setlocale", setlocale);
    add(b"extension_loaded", extension_loaded);
    add(b"phpversion", phpversion);
    add(b"zend_version", var::zend_version);
    add(b"get_loaded_extensions", get_loaded_extensions);
    add(b"boolval", boolval);
    add(b"filter_var", filter_var);
    add(b"filter_var_array", var::filter_var_array);
    add(b"localeconv", var::localeconv);
    add(b"print_r", print_r);
    // Environment / runtime-introspection stubs (no real engine state modelled).
    add(b"gc_collect_cycles", env::gc_collect_cycles);
    // gc_enable/gc_disable/gc_enabled are host builtins (WP-46): they flip
    // real collector state on the Vm and mirror zend.enable_gc.
    add(b"gc_mem_caches", env::gc_mem_caches);
    // gc_status is a host builtin (WP-46): it reports live collector state.
    add(b"getmypid", env::getmypid);
    add(b"memory_get_usage", env::memory_get_usage);
    add(b"memory_get_peak_usage", env::memory_get_usage);
    add(b"memory_reset_peak_usage", env::memory_reset_peak_usage);
    add(b"php_sapi_name", env::php_sapi_name);
    // Web-SAPI-only functions: the CLI oracle does not define them at all
    // (function_exists must stay false there).
    if php_types::sapi::sapi_name() != "cli" {
        add(b"getallheaders", env::getallheaders);
        add(b"apache_request_headers", env::getallheaders);
    }
    // ini_get/ini_set/ini_restore/ini_get_all are VM-side host builtins: the
    // mutable INI table lives in the Vm (php-runtime vm/ini.rs).
    add(b"posix_geteuid", env::posix_geteuid);
    add(b"php_ini_loaded_file", env::php_ini_loaded_file);
    add(b"php_ini_scanned_files", env::php_ini_scanned_files);
    add(b"phpinfo", env::phpinfo);
    // By-reference builtins (step 11c): their first argument binds the caller's
    // variable cell (D-R7).
    let mut add_ref = |name: &[u8], f: php_runtime::BuiltinRefFn| {
        r.insert(name.to_vec(), Builtin::RefFirst(f));
    };
    add_ref(b"array_push", array::array_push);
    add_ref(b"settype", array::settype);
    add_ref(b"sort", array::sort);
    add_ref(b"shuffle", array::shuffle);
    add_ref(b"rsort", array::rsort);
    add_ref(b"asort", array::asort);
    add_ref(b"natsort", array::natsort);
    add_ref(b"natcasesort", array::natcasesort);
    add_ref(b"arsort", array::arsort);
    add_ref(b"ksort", array::ksort);
    add_ref(b"krsort", array::krsort);
    add_ref(b"array_pop", array::array_pop);
    add_ref(b"array_shift", array::array_shift);
    add_ref(b"array_unshift", array::array_unshift);
    add_ref(b"array_splice", array::array_splice);
    r
}

/// First positional argument, or an `ArgumentCountError`-style fatal.
fn arg1<'a>(args: &'a [Zval], fname: &str) -> Result<&'a Zval, PhpError> {
    args.first()
        .ok_or_else(|| PhpError::ArgumentCountError(format!("{fname}() expects exactly 1 argument, 0 given")))
}

// --- output ---












// --- string / type inspection ---



// --- type predicates ---












// --- value casts ---






/// The extensions phpr substantially models, reported by `extension_loaded` and
/// `phpversion` so polyfill/feature guards take the same branch as the oracle:
/// Core, standard, SPL, pcre, json, mbstring, hash, date, openssl. Names lowercase.
/// openssl: phpr models TLS via the rustls-backed http/https stream wrapper (the
/// openssl/Composer-network filone). curl: the *easy* API only (curl.rs facade
/// over the same ureq transport); curl_multi_* stays undefined, so a dual-backend
/// consumer that probes for it (Composer's HttpDownloader::isCurlEnabled) still
/// takes the stream-wrapper path, while extension_loaded('curl') consumers
/// (monolog's handlers, Guzzle's sync CurlHandler) get the easy surface.
const LOADED_EXTENSIONS: &[&[u8]] = &[
    b"core", b"session", b"standard", b"spl", b"pcre", b"json", b"mbstring", b"hash", b"date", b"openssl",
    b"zip", b"dom", b"libxml", b"reflection", b"ctype", b"curl", b"pcntl", b"posix",
    b"pdo", b"pdo_sqlite", b"sqlite3", b"simplexml", b"bcmath", b"gmp",
    // ext/gd on the system libgd (vm/gd.rs + prelude_gd.php); ext/exif's
    // reader lives in exif.rs. WP's site-health keys off both names.
    b"gd", b"exif",
    // ext/fileinfo on the Rust detector (fileinfo.rs + prelude_fileinfo.php);
    // WP's wp_check_filetype_and_ext keys off extension_loaded('fileinfo').
    b"fileinfo",
    // ext/intl subset: idn_to_ascii/idn_to_utf8 (idn.rs, native punycode) +
    // normalizer_* (unicode-normalization) + prelude Normalizer class. The WP
    // suite gates remove_accents' NFD test on `@requires extension intl`.
    b"intl",
    // ext/xsl on the system libxslt (vm/xslt.rs + XSLTProcessor in the dom
    // prelude); WP_Test_XML_TestCase gates on class_exists('XSLTProcessor').
    b"xsl",
    // ext/tidy on the system libtidy (vm/tidy.rs + prelude/tidy.php); WP's
    // wpIsIniValueChangeable dataset gates on extension_loaded('Tidy').
    b"tidy",
    // ext/mysqli on the native Rust client (vm/mysqli.rs); mysqlnd is what the
    // oracle reports too (WP's utf8mb4 capability check keys off it).
    b"mysqli", b"mysqlnd",
    // filter_var / filter_var_array are implemented; the ext advertises them so
    // PHPUnit's bootstrap extension gate passes.
    b"filter",
    // Declared for PHPUnit's bootstrap gate; their heavy surfaces (token_get_all,
    // xml_parser_*, XMLWriter) are filled in test-driven — a use ahead of the
    // implementation surfaces as an honest "undefined function".
    b"xml", b"xmlwriter", b"tokenizer", b"phar",
    // §3.19 catena composer (S-127): iconv() core c'è; il resto della
    // superficie (iconv_strlen/substr/mime_*) si riempie test-driven, stesso
    // patto della riga sopra — un uso anticipato è un onesto "undefined
    // function". symfony/polyfill-mbstring esige ext-iconv nei METADATI.
    b"iconv",
    // (S-195 lot 51) loaded and switched off, as in the CLI of the oracle: vm/opcache.rs.
    b"zend opcache",
];

/// The same list with PHP's canonical casing, as `get_loaded_extensions()`
/// reports it (the check side is case-insensitive, the listing is not).
const LOADED_EXTENSIONS_CASED: &[&[u8]] = &[
    b"Core", b"session", b"standard", b"SPL", b"pcre", b"json", b"mbstring", b"hash", b"date", b"openssl",
    b"zip", b"dom", b"libxml", b"Reflection", b"ctype", b"curl", b"pcntl", b"posix",
    // §3.19 catena composer (S-127): la lista cased aveva PERSO SimpleXML
    // (drift vs la gemella lowercase) — extension_loaded('simplexml') diceva
    // sì mentre get_loaded_extensions() non lo listava, e il PlatformRepository
    // di Composer non materializzava ext-simplexml.
    b"PDO", b"pdo_sqlite", b"sqlite3", b"SimpleXML", b"bcmath", b"gmp",
    b"gd", b"exif",
    b"fileinfo",
    b"intl",
    b"xsl",
    b"tidy",
    b"mysqli", b"mysqlnd",
    b"filter",
    b"xml", b"xmlwriter", b"tokenizer", b"Phar",
    b"iconv",
    b"Zend OPcache",
];





