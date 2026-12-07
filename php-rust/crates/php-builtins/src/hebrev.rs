//! `hebrev(string $string, int $max_chars_per_line = 0): string` — a port of
//! ext/standard/string.c: logical ISO-8859-8 Hebrew → visual order (Hebrew
//! blocks reversed with mirrored brackets/slashes), then lines broken at
//! `$max_chars_per_line` from the end, avoiding word breaks.

use php_runtime::Ctx;
use php_types::{convert, PhpError, PhpStr, Zval};

fn isheb(c: u8) -> bool {
    (224..=250).contains(&c)
}
fn isblank(c: u8) -> bool {
    c == b' ' || c == b'\t'
}
fn isnewline(c: u8) -> bool {
    c == b'\n' || c == b'\r'
}

pub fn hebrev(args: &[Zval], ctx: &mut Ctx) -> Result<Zval, PhpError> {
    let s = convert::to_zstr(args.first().unwrap_or(&Zval::Null), ctx.diags);
    let max_chars = args.get(1).map_or(0, |v| convert::to_long_cast(v, ctx.diags));
    let str = s.as_bytes();
    let len = str.len();
    if len == 0 {
        return Ok(Zval::Str(PhpStr::from_str("")));
    }
    // The C string's terminator reads as 0 past the end.
    let at = |i: usize| str.get(i).copied().unwrap_or(0);
    let mut heb = vec![0u8; len];
    let mut target = len as isize - 1;
    let (mut block_start, mut block_end, mut tmp) = (0usize, 0usize, 0usize);
    let mut hebrew = isheb(at(0));
    loop {
        if hebrew {
            while (isheb(at(tmp + 1)) || isblank(at(tmp + 1)) || at(tmp + 1).is_ascii_punctuation() || at(tmp + 1) == b'\n')
                && block_end < len - 1
            {
                tmp += 1;
                block_end += 1;
            }
            for i in block_start + 1..=block_end + 1 {
                heb[target as usize] = match str[i - 1] {
                    b'(' => b')',
                    b')' => b'(',
                    b'[' => b']',
                    b']' => b'[',
                    b'{' => b'}',
                    b'}' => b'{',
                    b'<' => b'>',
                    b'>' => b'<',
                    b'\\' => b'/',
                    b'/' => b'\\',
                    c => c,
                };
                target -= 1;
            }
        } else {
            while !isheb(at(tmp + 1)) && at(tmp + 1) != b'\n' && block_end < len - 1 {
                tmp += 1;
                block_end += 1;
            }
            while (isblank(at(tmp)) || at(tmp).is_ascii_punctuation())
                && at(tmp) != b'/'
                && at(tmp) != b'-'
                && block_end > block_start
            {
                tmp -= 1;
                block_end -= 1;
            }
            for i in (block_start + 1..=block_end + 1).rev() {
                heb[target as usize] = str[i - 1];
                target -= 1;
            }
        }
        hebrew = !hebrew;
        block_start = block_end + 1;
        if block_end >= len - 1 {
            break;
        }
    }

    let mut out = Vec::with_capacity(len);
    let (mut begin, mut end) = (len - 1, len - 1);
    loop {
        let mut char_count: i64 = 0;
        while (max_chars == 0 || (max_chars > 0 && char_count < max_chars)) && begin > 0 {
            char_count += 1;
            begin -= 1;
            if isnewline(heb[begin]) {
                while begin > 0 && isnewline(heb[begin - 1]) {
                    begin -= 1;
                    char_count += 1;
                }
                break;
            }
        }
        if max_chars >= 0 && char_count == max_chars {
            // Try to avoid breaking words.
            let (mut new_count, mut new_begin) = (char_count, begin);
            while new_count > 0 {
                if isblank(heb[new_begin]) || isnewline(heb[new_begin]) {
                    break;
                }
                new_begin += 1;
                new_count -= 1;
            }
            if new_count > 0 {
                begin = new_begin;
            }
        }
        let orig_begin = begin;
        if isblank(heb[begin]) {
            heb[begin] = b'\n';
        }
        while begin <= end && isnewline(heb[begin]) {
            begin += 1;
        }
        if begin <= end {
            out.extend_from_slice(&heb[begin..=end]);
        }
        let mut i = orig_begin;
        while i <= end && isnewline(heb[i]) {
            out.push(heb[i]);
            i += 1;
        }
        begin = orig_begin;
        if begin == 0 {
            break;
        }
        begin -= 1;
        end = begin;
    }
    Ok(Zval::Str(PhpStr::new(out)))
}
