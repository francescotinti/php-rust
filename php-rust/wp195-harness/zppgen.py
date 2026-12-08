#!/usr/bin/env python3
"""zppgen.py <arginfo.tsv> <names-in-phpr.txt> <outdir> — matrix of ZPP probes over pure builtins."""
import re, sys, os
ALLOW = re.compile(r'^(str(len|pos|rpos|ipos|ripos|str|istr|rchr|rev|toupper|tolower|tr|_repeat|_pad|_replace|_ireplace|_contains|_starts_with|_ends_with|_split|_word_count|cmp|casecmp|ncmp|ncasecmp|natcmp|natcasecmp|ip_tags|ipslashes|ipcslashes|spn|cspn|pbrk|val)|substr(_count|_replace|_compare)?|uc(first|words)|lcfirst|l?trim|rtrim|chop|implode|explode|join|nl2br|wordwrap|chunk_split|addslashes|addcslashes|quotemeta|html(specialchars|entities|specialchars_decode)|html_entity_decode|number_format|md5|sha1|crc32|base64_(en|de)code|bin2hex|hex2bin|(raw)?url(en|de)code|http_build_query|levenshtein|similar_text|soundex|metaphone|chr|ord|dec(hex|bin|oct)|(hex|bin|oct)dec|base_convert|abs|ceil|floor|round|sqrt|pow|intdiv|fmod|exp|log|log10|sin|cos|tan|is_(nan|finite|infinite|numeric)|intval|floatval|boolval|array_(keys|values|merge|combine|flip|fill|fill_keys|pad|chunk|slice|sum|product|unique|reverse|search|key_exists|column|count_values|diff|intersect|diff_key|intersect_key|key_first|key_last|is_list|rand)|in_array|count|range|mb_(strlen|substr|strpos|strrpos|strtoupper|strtolower|str_split|substr_count|str_pad|strwidth|convert_case|strstr|trim|ucfirst|lcfirst)|ctype_\w+|preg_(quote|match|split|replace|grep)|json_(encode|decode)|ucwords|nl_langinfo|version_compare|checkdate|mktime|gmmktime|date|gmdate|strtotime|idate|long2ip|ip2long|iterator_to_array|lcg_value|max|min|sprintf|vsprintf|money_format|strval|ltrim|array_key_exists|str_word_count|utf8_(en|de)code|ctype_alpha|escapeshellarg|nl2br|strrev|array_map|array_filter|usleep_NO)$')
SC = {'string','int','float','bool','array','null','false','true'}
def parse(spec):
    ps=[]
    for p in spec.split(';'):
        if not p: continue
        ty, rest = p.split(' ',1)
        ps.append(dict(ty=ty, ref='&' in rest, var='...' in rest, opt=rest.endswith('='), name=rest.strip('&.=').lstrip('&.').lstrip('$').rstrip('=')))
    return ps
def alts(ty):
    if not ty: return None
    a=set(ty.lstrip('?').split('|'))
    if ty.startswith('?'): a.add('null')
    return a
def dummy(ty):
    a = alts(ty)
    if a is None or 'mixed' in a: return '1'
    for k,v in (('string',"'a'"),('int','1'),('float','1.5'),('bool','true'),('array','[1,2]'),('callable',"'strlen'"),('null','null')):
        if k in a: return v
    return None
VALS = {'obj':'new stdClass','sobj':'new Foo','arr':'[]','null':'null','int':'5','str':"'q'",'flt':'1.5','bool':'true','nstr':"'7'"}
def main():
    tsv, names, out = sys.argv[1:4]
    have = set(open(names).read().split())
    rows=[]
    for line in open(tsv, encoding='utf-8'):
        name, _, spec = line.rstrip('\n').partition('\t')
        if not ALLOW.match(name) or name not in have: continue
        ps = parse(spec)
        if any(p['ref'] for p in ps): continue
        ds = [dummy(p['ty']) for p in ps]
        for i,p in enumerate(ps[:4]):
            if p['var'] or any(d is None for d in ds[:i]): continue
            a = alts(p['ty'])
            if a is None or not a <= SC: continue
            req = [j for j,q in enumerate(ps) if not q['opt'] and not q['var']]
            n = max([i]+req)+1
            if any(ds[j] is None for j in range(n) if j!=i): continue
            for kind,val in VALS.items():
                args = [val if j==i else ds[j] for j in range(n)]
                rows.append((name,i,kind,'%s(%s)' % (name, ', '.join(args))))
    hdr = "class Foo { function __toString(){ return '3'; } }\nset_error_handler(function($n,$s){ echo '[',$n,':',$s,']'; return true; });\nfunction t($l,$f){ echo '#',$l,' '; try { $f(); echo 'ok'; } catch(Throwable $e){ echo get_class($e),':',$e->getMessage(); } echo \"\\n\"; }\n"
    for mode in ('weak','strict'):
        per = 400
        for k in range(0, len(rows), per):
            with open(os.path.join(out, 'zpp_%s_%02d.php' % (mode, k//per)), 'w') as f:
                f.write('<?php\n' + ('declare(strict_types=1);\n' if mode=='strict' else '') + hdr)
                for (name,i,kind,call) in rows[k:k+per]:
                    f.write("t('%s:%d:%s', function(){ return %s; });\n" % (name,i,kind,call))
    print(len(rows), 'cases', len(set(r[0] for r in rows)), 'functions')
main()
