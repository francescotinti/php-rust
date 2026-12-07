//! HTML entity builtins (step 56b): `htmlspecialchars`, `htmlspecialchars_decode`,
//! `htmlentities`, `html_entity_decode`, `get_html_translation_table`. Verified
//! byte-exact against PHP 8.5 (seeded fuzz over every doctype × quote flag).
//! `htmlspecialchars` touches only the five ASCII specials (`& < > " '`);
//! `htmlentities` also maps the HTML 4.01 named set (ENT_HTML401/ENT_XHTML) or
//! the HTML5 table (`html5_tables.rs`); ENT_XML1 has only the five XML
//! entities. Non-UTF-8 `$encoding` keys are not modelled.

use php_runtime::Ctx;
use php_types::{convert, PhpError, PhpStr, Zval};

/// Default `$flags` in PHP 8.1+: ENT_QUOTES | ENT_SUBSTITUTE | ENT_HTML401 = 11.
const DEFAULT_FLAGS: i64 = 11;

/// Named entities for the Latin-1 supplement, in code-point order U+00A0..=U+00FF.
const LATIN1: [&[u8]; 96] = [
    b"nbsp", b"iexcl", b"cent", b"pound", b"curren", b"yen", b"brvbar", b"sect", b"uml", b"copy",
    b"ordf", b"laquo", b"not", b"shy", b"reg", b"macr", b"deg", b"plusmn", b"sup2", b"sup3",
    b"acute", b"micro", b"para", b"middot", b"cedil", b"sup1", b"ordm", b"raquo", b"frac14",
    b"frac12", b"frac34", b"iquest", b"Agrave", b"Aacute", b"Acirc", b"Atilde", b"Auml", b"Aring",
    b"AElig", b"Ccedil", b"Egrave", b"Eacute", b"Ecirc", b"Euml", b"Igrave", b"Iacute", b"Icirc",
    b"Iuml", b"ETH", b"Ntilde", b"Ograve", b"Oacute", b"Ocirc", b"Otilde", b"Ouml", b"times",
    b"Oslash", b"Ugrave", b"Uacute", b"Ucirc", b"Uuml", b"Yacute", b"THORN", b"szlig", b"agrave",
    b"aacute", b"acirc", b"atilde", b"auml", b"aring", b"aelig", b"ccedil", b"egrave", b"eacute",
    b"ecirc", b"euml", b"igrave", b"iacute", b"icirc", b"iuml", b"eth", b"ntilde", b"ograve",
    b"oacute", b"ocirc", b"otilde", b"ouml", b"divide", b"oslash", b"ugrave", b"uacute", b"ucirc",
    b"uuml", b"yacute", b"thorn", b"yuml",
];

/// HTML 4.01 named entities beyond the Latin-1 supplement (the `symbols` +
/// `special` tables of Zend/ext/standard/html_tables.h), name → code point.
/// Completes D-56.1: WordPress' `WP_Scripts::localize` html_entity_decode()s
/// every translated string (`Crunching&hellip;` must round-trip to `…`).
const HTML401_EXT: [(&[u8], u32); 152] = [
    (b"fnof", 402),
    (b"Alpha", 913), (b"Beta", 914), (b"Gamma", 915), (b"Delta", 916),
    (b"Epsilon", 917), (b"Zeta", 918), (b"Eta", 919), (b"Theta", 920),
    (b"Iota", 921), (b"Kappa", 922), (b"Lambda", 923), (b"Mu", 924),
    (b"Nu", 925), (b"Xi", 926), (b"Omicron", 927), (b"Pi", 928),
    (b"Rho", 929), (b"Sigma", 931), (b"Tau", 932), (b"Upsilon", 933),
    (b"Phi", 934), (b"Chi", 935), (b"Psi", 936), (b"Omega", 937),
    (b"alpha", 945), (b"beta", 946), (b"gamma", 947), (b"delta", 948),
    (b"epsilon", 949), (b"zeta", 950), (b"eta", 951), (b"theta", 952),
    (b"iota", 953), (b"kappa", 954), (b"lambda", 955), (b"mu", 956),
    (b"nu", 957), (b"xi", 958), (b"omicron", 959), (b"pi", 960),
    (b"rho", 961), (b"sigmaf", 962), (b"sigma", 963), (b"tau", 964),
    (b"upsilon", 965), (b"phi", 966), (b"chi", 967), (b"psi", 968),
    (b"omega", 969), (b"thetasym", 977), (b"upsih", 978), (b"piv", 982),
    (b"bull", 8226), (b"hellip", 8230), (b"prime", 8242), (b"Prime", 8243),
    (b"oline", 8254), (b"frasl", 8260),
    (b"weierp", 8472), (b"image", 8465), (b"real", 8476), (b"trade", 8482),
    (b"alefsym", 8501),
    (b"larr", 8592), (b"uarr", 8593), (b"rarr", 8594), (b"darr", 8595),
    (b"harr", 8596), (b"crarr", 8629), (b"lArr", 8656), (b"uArr", 8657),
    (b"rArr", 8658), (b"dArr", 8659), (b"hArr", 8660),
    (b"forall", 8704), (b"part", 8706), (b"exist", 8707), (b"empty", 8709),
    (b"nabla", 8711), (b"isin", 8712), (b"notin", 8713), (b"ni", 8715),
    (b"prod", 8719), (b"sum", 8721), (b"minus", 8722), (b"lowast", 8727),
    (b"radic", 8730), (b"prop", 8733), (b"infin", 8734), (b"ang", 8736),
    (b"and", 8743), (b"or", 8744), (b"cap", 8745), (b"cup", 8746),
    (b"int", 8747), (b"there4", 8756), (b"sim", 8764), (b"cong", 8773),
    (b"asymp", 8776), (b"ne", 8800), (b"equiv", 8801), (b"le", 8804),
    (b"ge", 8805), (b"sub", 8834), (b"sup", 8835), (b"nsub", 8836),
    (b"sube", 8838), (b"supe", 8839), (b"oplus", 8853), (b"otimes", 8855),
    (b"perp", 8869), (b"sdot", 8901),
    (b"lceil", 8968), (b"rceil", 8969), (b"lfloor", 8970), (b"rfloor", 8971),
    (b"lang", 9001), (b"rang", 9002),
    (b"loz", 9674), (b"spades", 9824), (b"clubs", 9827), (b"hearts", 9829),
    (b"diams", 9830),
    (b"OElig", 338), (b"oelig", 339), (b"Scaron", 352), (b"scaron", 353),
    (b"Yuml", 376), (b"circ", 710), (b"tilde", 732),
    (b"ensp", 8194), (b"emsp", 8195), (b"thinsp", 8201), (b"zwnj", 8204),
    (b"zwj", 8205), (b"lrm", 8206), (b"rlm", 8207),
    (b"ndash", 8211), (b"mdash", 8212), (b"lsquo", 8216), (b"rsquo", 8217),
    (b"sbquo", 8218), (b"ldquo", 8220), (b"rdquo", 8221), (b"bdquo", 8222),
    (b"dagger", 8224), (b"Dagger", 8225), (b"permil", 8240),
    (b"lsaquo", 8249), (b"rsaquo", 8250), (b"euro", 8364),
];

fn flags_of(args: &[Zval], idx: usize, ctx: &mut Ctx) -> (bool, bool, bool) {
    let flags = args
        .get(idx)
        .map(|v| convert::to_long_cast(v, ctx.diags))
        .unwrap_or(DEFAULT_FLAGS);
    // Doctype bits (mask 48): ENT_HTML401=0 renders the apostrophe as the
    // numeric `&#039;`; ENT_XML1/ENT_XHTML/ENT_HTML5 use the named `&apos;`
    // (WP's esc_xml, WP-18) — except htmlentities under ENT_XHTML, whose
    // entity table has no `apos` (see there). (single, double, apos_named).
    (flags & 1 != 0, flags & 2 != 0, flags & 48 != 0)
}

fn doctype_of(args: &[Zval], ctx: &mut Ctx) -> i64 {
    args.get(1).map(|v| convert::to_long_cast(v, ctx.diags)).unwrap_or(DEFAULT_FLAGS) & 48
}

/// The input after PHP's UTF-8 validation (`None`: the result is "").
fn valid_input<'a>(args: &[Zval], s: &'a [u8], ctx: &mut Ctx) -> Option<std::borrow::Cow<'a, [u8]>> {
    let flags = args.get(1).map(|v| convert::to_long_cast(v, ctx.diags)).unwrap_or(DEFAULT_FLAGS);
    let utf8 = match args.get(2).map(|v| v.deref_clone()) {
        None | Some(Zval::Null) => true,
        Some(v) => matches!(convert::to_zstr(&v, ctx.diags).as_bytes().to_ascii_lowercase().as_slice(), b"utf-8" | b"utf8"),
    };
    super::html_utf8::sanitize(s, flags, utf8)
}

/// Encode the five ASCII specials into `out`; returns true if `b` was special.
fn encode_special(out: &mut Vec<u8>, b: u8, single: bool, double: bool, apos_named: bool) -> bool {
    match b {
        b'&' => out.extend_from_slice(b"&amp;"),
        b'<' => out.extend_from_slice(b"&lt;"),
        b'>' => out.extend_from_slice(b"&gt;"),
        b'"' if double => out.extend_from_slice(b"&quot;"),
        b'\'' if single && apos_named => out.extend_from_slice(b"&apos;"),
        b'\'' if single => out.extend_from_slice(b"&#039;"),
        _ => return false,
    }
    true
}

/// Decode one UTF-8 sequence at the start of `s`; returns `(codepoint, len)`.
/// Invalid bytes decode as the single raw byte.
fn decode_utf8(s: &[u8]) -> (u32, usize) {
    let b0 = s[0];
    let (len, init) = match b0 {
        0x00..=0x7f => return (b0 as u32, 1),
        0xc0..=0xdf => (2, (b0 & 0x1f) as u32),
        0xe0..=0xef => (3, (b0 & 0x0f) as u32),
        0xf0..=0xf7 => (4, (b0 & 0x07) as u32),
        _ => return (b0 as u32, 1),
    };
    if s.len() < len {
        return (b0 as u32, 1);
    }
    let mut cp = init;
    for &b in &s[1..len] {
        if b & 0xc0 != 0x80 {
            return (b0 as u32, 1);
        }
        cp = (cp << 6) | (b & 0x3f) as u32;
    }
    (cp, len)
}

/// Encode a code point as UTF-8 bytes.
fn encode_utf8(cp: u32) -> Vec<u8> {
    match char::from_u32(cp) {
        Some(c) => c.to_string().into_bytes(),
        None => Vec::new(),
    }
}

/// With `$double_encode=false`, an `&` opening an existing entity is left
/// alone. Returns the entity length (`&` through `;`) or `None`. PHP checks
/// the doctype's entity table: under ENT_HTML401 (`html401`) a named body
/// must be an HTML 4.01 entity; the other doctypes accept any well-formed
/// name (their tables are not carried here).
fn entity_len(s: &[u8], doctype: i64) -> Option<usize> {
    if s.first() != Some(&b'&') {
        return None;
    }
    let body_ok = |body: &[u8]| -> bool {
        if let Some(num) = body.strip_prefix(b"#") {
            if let Some(hex) = num.strip_prefix(b"x").or_else(|| num.strip_prefix(b"X")) {
                return !hex.is_empty() && hex.iter().all(|b| b.is_ascii_hexdigit());
            }
            return !num.is_empty() && num.iter().all(|b| b.is_ascii_digit());
        }
        // Named bodies: every real HTML entity name is >= 2 chars (lt, gt,
        // mu, …) — a 1-char body is never valid and PHP re-encodes its `&`.
        // Doctype bits: 0 HTML401, 16 XML1, 32 XHTML, 48 HTML5 (lenient).
        let html401 = || LATIN1.contains(&body) || HTML401_EXT.iter().any(|&(n, _)| n == body);
        let xml = matches!(body, b"amp" | b"lt" | b"gt" | b"quot" | b"apos");
        match doctype {
            0 => return body != b"apos" && (xml || html401()),
            16 => return xml,
            32 => return xml || html401(),
            _ => {}
        }
        dec5(body).is_some()
    };
    let end = s[1..].iter().take(32).position(|&b| b == b';')? + 1;
    body_ok(&s[1..end]).then_some(end + 1)
}

/// `htmlspecialchars($string, $flags = …, $encoding = null, $double_encode = true)`:
/// encode only the five ASCII specials.
pub fn htmlspecialchars(args: &[Zval], ctx: &mut Ctx) -> Result<Zval, PhpError> {
    let s = super::string::str_at(args, ctx, 0, "htmlspecialchars", 1)?;
    let (single, double, apos_named) = flags_of(args, 1, ctx);
    let Some(s) = valid_input(args, &s, ctx) else { return Ok(Zval::Str(PhpStr::new(Vec::new()))) };
    let double_encode = match args.get(3) {
        Some(v) => convert::to_bool(v, ctx.diags),
        None => true,
    };
    let mut out = Vec::with_capacity(s.len());
    let mut i = 0;
    while i < s.len() {
        let b = s[i];
        if b == b'&' && !double_encode {
            if let Some(len) = entity_len(&s[i..], doctype_of(args, ctx)) {
                out.extend_from_slice(&s[i..i + len]);
                i += len;
                continue;
            }
        }
        if !encode_special(&mut out, b, single, double, apos_named) {
            out.push(b);
        }
        i += 1;
    }
    Ok(Zval::Str(PhpStr::new(out)))
}

/// `htmlentities($string, $flags = …)`: encode the five specials plus the
/// Latin-1 supplement named entities.
pub fn htmlentities(args: &[Zval], ctx: &mut Ctx) -> Result<Zval, PhpError> {
    let s = super::string::str_at(args, ctx, 0, "htmlentities", 1)?;
    let (single, double, apos_named) = flags_of(args, 1, ctx);
    let Some(s) = valid_input(args, &s, ctx) else { return Ok(Zval::Str(PhpStr::new(Vec::new()))) };
    let double_encode = args.get(3).is_none_or(|v| convert::to_bool(v, ctx.diags));
    let doctype = doctype_of(args, ctx);
    let apos_named = apos_named && doctype != 32; // the XHTML entity table maps ' to &#039;
    let xml1 = doctype == 16;
    let mut out = Vec::with_capacity(s.len());
    let mut i = 0;
    while i < s.len() {
        if s[i] == b'&' && !double_encode {
            if let Some(len) = entity_len(&s[i..], doctype_of(args, ctx)) {
                out.extend_from_slice(&s[i..i + len]);
                i += len;
                continue;
            }
        }
        if doctype == 48 {
            i += encode_html5(&mut out, &s[i..], single, double);
            continue;
        }
        if s[i] < 0x80 {
            if !encode_special(&mut out, s[i], single, double, apos_named) {
                out.push(s[i]);
            }
            i += 1;
        } else {
            let (cp, len) = decode_utf8(&s[i..]);
            if xml1 {
                // ENT_XML1 has no named entities beyond the five specials.
                out.extend_from_slice(&s[i..i + len]);
            } else if (0xa0..=0xff).contains(&cp) {
                out.push(b'&');
                out.extend_from_slice(LATIN1[(cp - 0xa0) as usize]);
                out.push(b';');
            } else if let Some((name, _)) = HTML401_EXT.iter().find(|&&(_, c)| c == cp) {
                out.push(b'&');
                out.extend_from_slice(name);
                out.push(b';');
            } else {
                out.extend_from_slice(&s[i..i + len]);
            }
            i += len;
        }
    }
    Ok(Zval::Str(PhpStr::new(out)))
}

/// Resolve a single entity body (the chars between `&` and `;`) to its bytes, or
/// `None` to leave the `&` literal. `full` enables named Latin-1 + numeric forms.
fn decode_entity(ent: &[u8], full: bool, single: bool, double: bool, doctype: i64) -> Option<Vec<u8>> {
    match ent {
        // `&apos;` only outside HTML 4.01 (ENT_XML1/XHTML/HTML5) under ENT_QUOTES.
        b"apos" if single && doctype != 0 => return Some(vec![b'\'']),
        b"amp" => return Some(vec![b'&']),
        b"lt" => return Some(vec![b'<']),
        b"gt" => return Some(vec![b'>']),
        b"quot" if double => return Some(vec![b'"']),
        b"#039" | b"#39" if single => return Some(vec![b'\'']),
        _ => {}
    }
    // Numeric entities (traverse_for_entities): a `'`/`"` only under its quote
    // flag; htmlspecialchars_decode (`!full`) only the five specials.
    if let Some(num) = ent.strip_prefix(b"#") {
        let cp = match num.strip_prefix(b"x").or_else(|| num.strip_prefix(b"X")) {
            Some(hex) => u32::from_str_radix(std::str::from_utf8(hex).ok()?, 16).ok()?,
            None => std::str::from_utf8(num).ok()?.parse::<u32>().ok()?,
        };
        let quote_ok = !((cp == 39 && !single) || (cp == 34 && !double));
        let special = matches!(cp, 34 | 38 | 39 | 60 | 62);
        return (quote_ok && (full || special) && cp_allowed(cp, doctype)).then(|| encode_utf8(cp));
    }
    if !full || doctype == 16 {
        return None; // ENT_XML1 knows only the five XML entities
    }
    if doctype == 48 {
        // Like traverse_for_entities: a name expanding to a quote obeys the quote flags.
        return dec5(ent).filter(|v| !((*v == b"'" && !single) || (*v == b"\"" && !double))).map(<[u8]>::to_vec);
    }
    // Named Latin-1 entity → its code point.
    if let Some(idx) = LATIN1.iter().position(|&name| name == ent) {
        return Some(encode_utf8(0xa0 + idx as u32));
    }
    // HTML 4.01 symbols/special (Greek, dashes, quotes, arrows, maths, …).
    HTML401_EXT
        .iter()
        .find(|&&(name, _)| name == ent)
        .map(|&(_, cp)| encode_utf8(cp))
}

/// `unicode_cp_is_allowed` for a numeric entity, per doctype (0 HTML401,
/// 16 XML1, 32 XHTML, 48 HTML5, which also refuses a numeric CR).
fn cp_allowed(cp: u32, doctype: i64) -> bool {
    match doctype {
        0 => matches!(cp, 0x09 | 0x0A | 0x0D | 0x20..=0x7E | 0xA0..=0xD7FF | 0xE000..=0x10FFFF),
        48 => matches!(cp, 0x09 | 0x0A | 0x0C | 0x20..=0x7E | 0xA0..=0xD7FF)
            || (matches!(cp, 0xE000..=0x10FFFF) && (cp & 0xFFFF) < 0xFFFE && !(0xFDD0..=0xFDEF).contains(&cp)),
        _ => matches!(cp, 0x09 | 0x0A | 0x0D | 0x20..=0xD7FF | 0xE000..=0xFFFD | 0x10000..=0x10FFFF),
    }
}

fn decode_all(s: &[u8], full: bool, single: bool, double: bool, doctype: i64) -> Vec<u8> {
    let mut out = Vec::with_capacity(s.len());
    let mut i = 0;
    while i < s.len() {
        if s[i] == b'&' {
            if let Some(rel) = s[i + 1..].iter().position(|&b| b == b';') {
                let semi = i + 1 + rel;
                if let Some(repl) = decode_entity(&s[i + 1..semi], full, single, double, doctype) {
                    out.extend_from_slice(&repl);
                    i = semi + 1;
                    continue;
                }
            }
        }
        out.push(s[i]);
        i += 1;
    }
    out
}

/// `htmlspecialchars_decode($string, $flags = …)`: reverse the five specials.
pub fn htmlspecialchars_decode(args: &[Zval], ctx: &mut Ctx) -> Result<Zval, PhpError> {
    let s = super::string::str_at(args, ctx, 0, "htmlspecialchars_decode", 1)?;
    let (single, double, _) = flags_of(args, 1, ctx);
    let doctype = doctype_of(args, ctx);
    Ok(Zval::Str(PhpStr::new(decode_all(&s, false, single, double, doctype))))
}

/// `html_entity_decode($string, $flags = …)`: reverse named (Latin-1) + numeric
/// entities as well as the five specials.
pub fn html_entity_decode(args: &[Zval], ctx: &mut Ctx) -> Result<Zval, PhpError> {
    let s = super::string::str_at(args, ctx, 0, "html_entity_decode", 1)?;
    let (single, double, _) = flags_of(args, 1, ctx);
    let doctype = doctype_of(args, ctx);
    Ok(Zval::Str(PhpStr::new(decode_all(&s, true, single, double, doctype))))
}

fn dec5(name: &[u8]) -> Option<&'static [u8]> {
    let t = super::html5_tables::DEC5;
    t.binary_search_by(|e| e.0.cmp(name)).ok().map(|i| t[i].1)
}

fn enc5(key: &[u8]) -> Option<&'static [u8]> {
    let t = super::html5_tables::ENC5;
    t.binary_search_by(|e| e.0.cmp(key)).ok().map(|i| t[i].1)
}

/// One step of ENT_HTML5 `htmlentities` at the start of `s`; returns the bytes
/// consumed. A two-code-point entity wins (`<` + U+20D2 → `&nvlt;`, `fj` →
/// `&fjlig;`), then the quote-aware specials, then the one-code-point table.
fn encode_html5(out: &mut Vec<u8>, s: &[u8], single: bool, double: bool) -> usize {
    let (_, l1) = decode_utf8(s);
    if l1 < s.len() {
        let (_, l2) = decode_utf8(&s[l1..]);
        if let Some(name) = enc5(&s[..l1 + l2]) {
            out.push(b'&');
            out.extend_from_slice(name);
            out.push(b';');
            return l1 + l2;
        }
    }
    if l1 == 1 && encode_special(out, s[0], single, double, true) {
        return 1;
    }
    match enc5(&s[..l1]).filter(|_| !matches!(s[0], b'"' | b'\'')) {
        Some(name) => {
            out.push(b'&');
            out.extend_from_slice(name);
            out.push(b';');
        }
        None => out.extend_from_slice(&s[..l1]),
    }
    l1
}

/// `get_html_translation_table($table = HTML_SPECIALCHARS, $flags = …, $encoding = "UTF-8")`
/// (UTF-8 keys), in PHP's order: the keys sorted by their bytes.
pub fn get_html_translation_table(args: &[Zval], ctx: &mut Ctx) -> Result<Zval, PhpError> {
    let table = args.first().map_or(0, |v| convert::to_long_cast(v, ctx.diags));
    let (single, double, apos_named) = flags_of(args, 1, ctx);
    let doctype = args.get(1).map_or(DEFAULT_FLAGS, |v| convert::to_long_cast(v, ctx.diags)) & 48;
    let apos_named = apos_named && !(table == 1 && doctype == 32); // as in htmlentities
    let mut rows: Vec<(Vec<u8>, Vec<u8>)> = Vec::new();
    let mut special = |b: u8| {
        let mut e = Vec::new();
        if encode_special(&mut e, b, single, double, apos_named) {
            rows.push((vec![b], e));
        }
    };
    for b in [b'"', b'&', b'\'', b'<', b'>'] {
        special(b);
    }
    let ent = |name: &[u8]| [b"&".as_slice(), name, b";"].concat();
    if table == 1 {
        match doctype {
            48 => {
                for &(k, v) in super::html5_tables::ENC5 {
                    if !matches!(k, b"\"" | b"&" | b"'" | b"<" | b">") {
                        rows.push((k.to_vec(), ent(v)));
                    }
                }
            }
            16 => {}
            _ => {
                for (i, n) in LATIN1.iter().enumerate() {
                    rows.push((encode_utf8(0xa0 + i as u32), ent(n)));
                }
                for &(n, cp) in HTML401_EXT.iter() {
                    rows.push((encode_utf8(cp), ent(n)));
                }
            }
        }
    }
    rows.sort();
    let mut a = php_types::PhpArray::new();
    for (k, v) in rows {
        a.insert(php_types::Key::from_bytes(&k), Zval::Str(PhpStr::new(v)));
    }
    Ok(Zval::Array(std::rc::Rc::new(a)))
}
