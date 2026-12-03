#!/bin/bash
# s195m-pair-s192.sh <tentativo> — S-195 notte m: coppia full/media WP t47 @ copia dello STASH s192 (s192 contro s191 nella stessa
# notte). COPIA DICHIARATA di s195n-pair-s191.sh (manifest accanto, generatore gen-notte-s195m.py) coi SOLI adattamenti: binario in
# /private/tmp/phpr-s195m-bin, pair109 = copia dichiarata con lo stesso binario, etichette t47/s192. Testo precedente sotto:
# s195n-pair-s191.sh <tentativo> — S-195 notte: coppia full/media WP t32 @ copia dello STASH s191 (s191 contro s190 nella stessa
# notte). COPIA DICHIARATA di wp194-harness/s194b-pair.sh (manifest accanto, generatore gen-notte-s195.py) coi SOLI adattamenti:
# harness wp195 (verdetto s195-pair-verdetto-<t>.out, pair195-<t>.done), binario = copia dello stash in /private/tmp/phpr-s195n-bin (non la
# canonica), pair109 = copia dichiarata con lo stesso binario, etichette t32/s191. Testo precedente sotto:
# s194b-pair.sh <tentativo> — S-194 notte b: coppia full/media WP t29 @ pin s190 (DOVUTA: conferma di s187..s190; t28 era
# @ s186). COPIA DICHIARATA di s194-pair.sh (manifest s194b-pair-copia.diff, generatore gen-notte-s194b.py) coi SOLI
# adattamenti: etichette t29/s190; mediane storiche + t28=1,646 (banda di giudizio INVARIATA [1,738;1,799]: il confronto con
# t28 lo fa s194b-notte-confronto.py); messaggi riferiti al pin s190. Stesse cartelle (i nomi portano il tag). Testo sotto:
# s194-pair.sh <tentativo> — S-194: coppia full/media WP t28 @ pin s186 (DOVUTA: pin nuovo con le leve di S-194; t27 era
# @ s185). COPIA DICHIARATA di ../wp193-harness/s193-pair.sh (manifest s194-pair-copia.diff, generatore gen-notte-s194.py)
# coi SOLI adattamenti: nomi s194/pair194/t28; harness wp194; mediane storiche + t27=1,705 (banda di giudizio INVARIATA
# [1,738;1,799]: il confronto con t27 lo fa s194-notte-confronto.py); messaggi riferiti al pin s186. Testo S-193 sotto:
# s193-pair.sh <tentativo> — S-193: coppia full/media WP t27 @ pin s185 (DOVUTA: pin nuovo, WordPress mai rimisurato dopo le
# sei leve di S-192; t26 era @ s184). COPIA DICHIARATA di ../wp191-harness/s191-pair.sh (manifest s193-pair-copia.diff,
# generatore gen-notte-s193.py) coi SOLI adattamenti: nomi s193/pair193/t27; harness wp193; mediane storiche + t26=1,751
# (banda di giudizio INVARIATA [1,738;1,799]); messaggi riferiti al pin s185 (attribuzione per leva). Testo S-191 sotto:
# s191-pair.sh <tentativo> — S-191: coppia full/media WP t26 @ pin s184 (DOVUTA: pin nuovo con TRE cambiamenti per nome — cura
# §3.35 + O(1) v2, routing php-types S-188, §3.39 — più main 72f688c3; t25 era @ s182). COPIA DICHIARATA di
# ../wp184-harness/s184-pair.sh (manifest s191-pair-copia.diff, generatore gen-notte-s191.py) coi SOLI adattamenti: nomi
# s191/pair191/t26; harness wp191; PIN_ATTESO/SRV_ATTESO dal lanciatore (s184 / server s190); mediane storiche + t25=1,747
# (banda giudizio INVARIATA [1,738;1,799]); messaggi riferiti al pin s184 (tre cause: attribuzione per braccio, mai d'ufficio
# alla cura O(1)). Tutto il resto INVARIATO (testo S-184/S-182/S-181 conservato sotto).
# s184-pair.sh <tentativo> — S-184: coppia full/media WP @ pin s182 (DOVUTA: pin nuovo, promozione COMPOSTA stash s192 (notte m S-195, s192 contro s191); criterio
# s184-criterio-coppia-t25.md). COPIA DICHIARATA di wp182-harness/s182-pair.sh (manifest s184-pair-copia.diff) coi SOLI adattamenti:
# nomi s184/pair184/t25; harness wp184; pin s182 = PIN_ATTESO/SRV_ATTESO dagli stash (avvio-coppia-s184.sh); mediane storiche
# + t24=1,770 (banda giudizio INVARIATA [1,738;1,799]); messaggi GIÙ/REGRESSIONE riferiti a stash s192 (notte m S-195, s192 contro s191) (pin NUOVO: la direzione
# è della leva, sotto-risoluzione dichiarata). Tutto il resto INVARIATO (testo S-182/S-181 conservato sotto).
# s182-pair.sh <tentativo> — S-182 ISTRUTTORIA: RIMISURA della coppia full/media WP sullo STESSO pin s181 (t24; criterio s182-criterio-istruttoria.md).
# COPIA DICHIARATA di wp181-harness/s181-pair.sh (manifest s182-pair-copia.diff) coi SOLI adattamenti:
# nomi s182/pair182/t24; harness wp182; pin s181 = PIN_ATTESO/SRV_ATTESO dagli stash (avvio-istruttoria-s182.sh);
# mediane storiche con t23=1,799 (t22 abortita rc=8, nessuna mediana; banda giudizio INVARIATA [1,738;1,799]); messaggio GIU': stesso pin,
# lettura. Tutto il resto INVARIATO (testo S-181 conservato sotto).
# s181-pair.sh <tentativo> — coppia full/media WP @ pin s181 (DOVUTA: pin nuovo, promozione L-CR1 S-181).
# COPIA DICHIARATA di wp180-harness/s180-pair.sh (manifest s181-pair-copia.diff) coi SOLI adattamenti:
# nomi s181/pair181/t22; harness wp181; pin s181 = PIN_ATTESO/SRV_ATTESO dagli stash (s181-lancio-coppia.sh);
# mediane storiche con t21=1,744 (banda giudizio INVARIATA [1,738;1,799]); attesa di leva nel messaggio GIU': L-CR1
# direzione ≤0 SOTTO-risoluzione. Tutto il resto INVARIATO (testo S-180 conservato sotto).
# s175-pair.sh <tentativo> — coppia full/media WP @ pin s175 (DOVUTA: pin nuovo, promozione Sweep-in-op C S-175).
# COPIA DICHIARATA di wp172-harness/s173-pair.sh (manifest s175-pair-copia.diff) coi SOLI adattamenti:
# nomi s175/pair181/t22; harness wp174; pin s175 = phpr 5de14d6856d760a8 + server PLACEHOLDER (inserito DOPO
# pin-server.sh, dichiarazione nel criterio); mediane storiche con t19=1,772 (banda giudizio INVARIATA [1,738;1,799]);
# attesa di leva nel messaggio GIU': Sweep-in-op (B+C): direzione ≤0, SOTTO-risoluzione (quota «op in place + Sweep»
# e for canonici in WP non censita). Tutto il resto INVARIATO (testo S-173 conservato sotto per storia).
# s173-pair.sh <tentativo> — S-164 p.1a: coppia full/media WP @ pin s173 (DOVUTA: pin nuovo)
# criteri s132/s146/s148 EREDITATI INVARIATI + s181-criterio-pair-t22.md
# (GIUDIZIO CANONICO a MEDIANA per finestra vs t1=1,799 t2=1,738 t3=1,789 t4=1,781 t5=1,757 t6=1,771 t7=1,795 t8=1,754 t9=1,767 t10=1,760 t11=1,765 t12=1,767 t13=1,763 t14=1,761 t15=1,746 t16=1,749 t17=1,776 t18=1,769 —
# az.rev.3 S-149; banda-unione degradata a companion descrittivo).
# COPIA DICHIARATA di wp172-harness/s172-pair.sh (manifest
# s173-pair-copia.diff) coi SOLI adattamenti:
# nomi s173/pair172/t19; pin s173 = placeholder da4921a52eba0187/2d2adc4549a820e0
# (inseriti DOPO la promozione; era phpr 5f2dff7d + server 812f7962);
# mediane storiche con t17=1,776 t18=1,769 (banda giudizio INVARIATA
# [1,738;1,799]); attesa di leva nel messaggio GIU': fetta 3 (P3 peephole $s OP= $o->x + P4 borrow unico): direzione ≤0, SOTTO-risoluzione (quota prop-Long in WP non censita);
# EMENDE az.rev. S-157 #3-#4 EREDITATE: header del verdetto coi pin dall'HASH
# MISURATO + sentinella language-server registrata nel verdetto (inizio e fine).
# Le emende S-136 (assestamento a STREAK + retry gate x3) EREDITATE INVARIATE.
# Tutto il resto INVARIATO: warm-up media-only MAI giudicata, quiescenza gate
# SEPARATO per gamba, gate ictx/s a mediana PER MOTORE (pair109 INVARIATA).
# rc autoritativo = SOLO pair-out/pair172-<tentativo>.done scritto QUI.
set -u
export PATH=/usr/bin:/bin:/usr/sbin:/opt/homebrew/bin
REPO="/Volumes/Extreme Pro/Claude/php-rust-experiment/php-rust"
H="$REPO/wp195-harness"
H109="$REPO/wp109-harness"
QUIESCE="$REPO/wp129-harness/s129-quiescenza.sh"
T="${1:?tentativo (es. t2)}"
OUT="$H/pair-out"; mkdir -p "$OUT"
VERD="$H/s195-pair-verdetto-$T.out"
if [ -e "$VERD" ]; then
  echo "verdetto $VERD ESISTE — tentativo nuovo = file nuovo (az.rev. S-131 #5)" >&2
  exit 7
fi
DONE="$OUT/pair195-$T.done"
WPDEV="/Users/francescotinti/Claude/wpdev"
ORACLE=/opt/homebrew/opt/php/bin/php
PHPR="/private/tmp/phpr-s195m-bin/phpr-s192"
GUARD="/Volumes/Extreme Pro/Claude/wp62-harness/uploads-guard.sh"
step(){ echo "$(date +%H:%M:%S) $1" >> "$OUT/progress-$T.txt"; }
: > "$OUT/progress-$T.txt"
rm -f "$DONE"

PIN_ATTESO="${PIN_ATTESO:-PLACEHOLDER-PIN-S184}"
SRV_ATTESO="${SRV_ATTESO:-PLACEHOLDER-SRV-S190}"
PIN="$(shasum -a 256 "$PHPR" | cut -c1-16)"
SRV="$(shasum -a 256 "$HOME/Claude/php-rust-output/release/php-server" | cut -c1-16)"
if [ "$PIN" != "$PIN_ATTESO" ] || [ "$SRV" != "$SRV_ATTESO" ]; then
  step "ABORT pin: phpr=$PIN (atteso $PIN_ATTESO) server=$SRV (atteso $SRV_ATTESO)"
  echo "rc=9 pin-mismatch" > "$DONE"; exit 9
fi

# sentinella language-server (az.rev. S-157 #4): registrata nel verdetto,
# inizio e fine finestra; presenza != esclusione (misure a user-CPU), si dichiara.
ls_sentinel(){ pgrep -fl 'language[_-]server|Antigravity|rust-analyzer|intelephense|serena|gopls|pylsp|solargraph' 2>/dev/null | grep -v pgrep | awk '{print $2}' | sort -u | tr '\n' ' '; }
LS_START="$(ls_sentinel)"
step "sentinella LS inizio: ${LS_START:-nessuno}"

quiesce_gate(){ # $1=etichetta — gate SEPARATO, rc nel suo file (mai nel comando del lancio)
  # EMENDA DICHIARATA (t3, dopo rc=8 t1 E t2 allo STESSO confine leg2-off):
  # attesa di ASSESTAMENTO per mediaanalysisd (digerisce il churn immagini
  # delle gambe media, flare ~25' dopo l'avvio del ciclo) PRIMA del gate —
  # il gate resta AUTORITATIVO e invariato (stesso modello del quiet_wait
  # del runner CI).
  # EMENDA 2 (t4, dopo rc=8 t3 su leg3-off: il daemon OSCILLA 4→23% in 30 s
  # e una valle breve faceva partire il gate sul picco): (a) l'assestamento
  # richiede una STREAK di 4 campioni consecutivi <5% a passo 5 s (~20 s di
  # quiete continua, la scala dei due campioni del gate); (b) un gate che
  # morde a un confine si RITENTA fino a 3 volte (ri-assestando) prima di
  # abortire — il gate in sé resta invariato; si smette solo di buttare le
  # gambe valide già misurate per UN flare tra le gambe.
  local attempt q
  for attempt in 1 2 3; do
    local w=0 streak=0 c
    while :; do
      c=$(ps -Ao %cpu,comm | awk 'index($0,"mediaanalysisd"){s+=$1} END{printf "%.1f", s+0}')
      if awk -v a="$c" 'BEGIN{exit !(a<5.0)}'; then
        streak=$((streak+1))
        [ "$streak" -ge 4 ] && break
      else
        [ "$streak" -gt 0 ] && step "assestamento $1 (att.$attempt): streak rotta a $streak da $c%"
        streak=0
        w=$((w+1)); step "assestamento $1 (att.$attempt): mediaanalysisd $c% (attesa ~$((w*15))s)"
        [ "$w" -gt 90 ] && break
        /bin/sleep 10
      fi
      /bin/sleep 5
    done
    "$QUIESCE" "$OUT/quiesce-$T-$1.rc" > "$OUT/quiesce-$T-$1.log" 2>&1
    q=$?
    step "quiescenza $1 rc=$q tentativo-gate=$attempt (file: pair-out/quiesce-$T-$1.rc)"
    [ "$q" = 0 ] && return 0
  done
  echo "rc=8 quiescenza-fail su $1 (3 tentativi)" > "$DONE"; exit 8
}

reset_env(){
  mysql -h 127.0.0.1 -u root -e "DROP DATABASE IF EXISTS wptests; CREATE DATABASE wptests; GRANT ALL ON wptests.* TO 'wp'@'%';" || exit 3
  find "$WPDEV/src/wp-content/uploads" -mindepth 1 -delete 2>/dev/null
}

warmup_media(){ # $1=etichetta dir (warmup|rewarmup) — bilaterale, MAI giudicata
  mkdir -p "$OUT/$1-$T"
  "$GUARD" backup-wipe >> "$OUT/progress-$T.txt" 2>&1 || { echo "rc=4 guard-backup" > "$DONE"; exit 4; }
  cd "$WPDEV" || { echo "rc=2 wpdev" > "$DONE"; exit 2; }
  step "$1 media oracle"
  reset_env
  MIMALLOC_PURGE_DELAY=0 /usr/bin/time -l "$ORACLE" vendor/bin/phpunit --group media \
    > "$OUT/$1-$T/media-oracle.txt" 2> "$OUT/$1-$T/media-oracle.time"
  step "$1 media oracle rc=$?"
  step "$1 media phpr (on)"
  reset_env
  MIMALLOC_PURGE_DELAY=0 /usr/bin/time -l "$PHPR" vendor/bin/phpunit --group media \
    > "$OUT/$1-$T/media-phpr.txt" 2> "$OUT/$1-$T/media-phpr.time"
  step "$1 media phpr rc=$?"
  find "$WPDEV/src/wp-content/uploads" -mindepth 1 -delete 2>/dev/null
  "$GUARD" restore >> "$OUT/progress-$T.txt" 2>&1
  step "$1 DONE (mai giudicata)"
}

# ---- WARM-UP dichiarato (criterio p.2): media-only bilaterale, MAI giudicata
quiesce_gate warmup
warmup_media warmup

# ---- 6 gambe TUTTE ON leg1-on..leg6-on (criterio p.1: off PENSIONATA; pair109 INVARIATA)
# S-146 p.5: NESSUNA inserzione tra le gambe (az.rev. S-142 #2: replica
# peak-only SENZA inserzione; i peak per gamba sono osservativi nel giudice).
RC=0
for leg in 1 2 3 4 5 6; do
  for mode in on; do
    quiesce_gate "leg$leg-$mode"
    step "gamba $mode-$leg START"
    "$H/s195m-pair109-s192.sh" "$mode" >> "$OUT/progress-$T.txt" 2>&1
    lrc=$?
    step "gamba $mode-$leg rc=$lrc"
    [ "$lrc" = 0 ] || RC=1
    rm -rf "$OUT/$T-leg$leg-$mode"
    mv "$H109/pair-out-$mode" "$OUT/$T-leg$leg-$mode"
    mv "$H109/pair109-ratios-$mode.out" "$OUT/$T-leg$leg-$mode/ratios.out" 2>/dev/null
  done
done

# ---- giudice meccanico dai .time: header con rc quiescenza, ictx/s mediana PER
# MOTORE, az.rev. #3: riferimento PER CONFIGURAZIONE (ON-ONLY canonico) + firma
# per gamba (ictx% della mediana del motore, rank CPU oracle) + DERIVA (s148 p.4).
python3 - "$OUT" "$T" "$PIN" "$SRV" > "$VERD" <<'PY'
import re, sys, statistics, os
out, T = sys.argv[1], sys.argv[2]
PINH, SRVH = sys.argv[3], sys.argv[4]  # az.rev. S-157 #3: identita' dall'HASH MISURATO
def t(f):
    d = {}
    for l in open(f, errors="replace"):
        m = re.search(r"([\d.]+)\s+real", l);  d.update(real=float(m.group(1))) if m else None
        m = re.search(r"([\d.]+)\s+user", l);  d.update(user=float(m.group(1))) if m else None
        m = re.search(r"([\d.]+)\s+sys", l);   d.update(sys=float(m.group(1))) if m else None
        m = re.search(r"^\s*(\d+)\s+involuntary context switches", l); d.update(ictx=int(m.group(1))) if m else None
        m = re.search(r"^\s*(\d+)\s+peak memory footprint", l); d.update(pf=int(m.group(1))) if m else None
    return d
legs = ["leg1-on", "leg2-on", "leg3-on", "leg4-on", "leg5-on", "leg6-on"]
print(f"== s195 coppia t47: WP full+media @ stash s192 MISURATO phpr={PINH} server={SRVH} tentativo={T} (criteri s132/s146/s148 EREDITATI + s184-criterio-coppia-t25.md: giudizio a MEDIANA per finestra, az.rev.3 S-149) ==")
print(f"grade=VERDICT  # derivazione meccanica dai .time; rc autoritativo = pair-out/pair195-{T}.done")
print("# full: cpu=user+sys (etichettato); media: CANONICA=user-only + companion (az.rev. S-128 #3)")
print("# az.rev. S-131 #3: riferimento PER CONFIGURAZIONE, ON-ONLY = canonico; firma per gamba")
print("# az.rev. S-136 #2: lettura firma PRE-REGISTRATA: >150% med MOTORE = SPORCA (esclusa); 120-150% = ELEVATA (nel canone, annotata); <=120% pulita")
for tag in ["warmup"] + legs:
    p = f"{out}/quiesce-{T}-{tag}.rc"
    v = open(p).read().strip() if os.path.exists(p) else "MANCANTE"
    print(f"quiescenza {tag}: rc={v} (file: pair-out/quiesce-{T}-{tag}.rc)")
O, P, OM, PM = {}, {}, {}, {}
for leg in legs:
    d = f"{out}/{T}-{leg}"
    O[leg] = t(f"{d}/full-oracle.time"); P[leg] = t(f"{d}/full-phpr.time")
    OM[leg] = t(f"{d}/media-oracle.time"); PM[leg] = t(f"{d}/media-phpr.time")
ictx_s = {}
for leg in legs:
    for side, d in (("oracle", O[leg]), ("phpr", P[leg])):
        ictx_s[f"{leg}-{side}"] = d["ictx"] / d["real"] if d.get("real") else -1.0
med = {side: statistics.median([ictx_s[f"{l}-{side}"] for l in legs if ictx_s[f"{l}-{side}"] >= 0])
       for side in ("oracle", "phpr")}
ocpu_rank = sorted(legs, key=lambda l: O[l]["user"] + O[l]["sys"])
flag_legs = set()
for leg in legs:
    fo, fp = ictx_s[f"{leg}-oracle"], ictx_s[f"{leg}-phpr"]
    flagged = (med["oracle"] > 0 and fo > 1.5 * med["oracle"]) or (med["phpr"] > 0 and fp > 1.5 * med["phpr"])
    if flagged: flag_legs.add(leg)
    po = 100.0 * fo / med["oracle"] if med["oracle"] > 0 else -1
    pp = 100.0 * fp / med["phpr"] if med["phpr"] > 0 else -1
    rk = ocpu_rank.index(leg) + 1
    print(f"{leg}: ictx/s oracle={fo:.0f} phpr={fp:.0f}" + ("  SEGNALATA(>1,5x med MOTORE)" if flagged else "  contesa ok"))
    eleva = "  ELEVATA(120-150% med MOTORE: resta nel canone, annotata — az.rev. S-136 #2)" if (not flagged and (po > 120 or pp > 120)) else ""
    print(f"  firma {leg}: ictx%med oracle={po:.0f}% phpr={pp:.0f}% rank_cpu_oracle={rk}/6 (1=piu' veloce){eleva}")
print(f"ictx_s_mediana_oracle={med['oracle']:.0f} ictx_s_mediana_phpr={med['phpr']:.0f}  # PER MOTORE")
clean = [l for l in legs if l not in flag_legs]
print(f"gambe pulite: {clean}")
for leg in legs:
    oc = O[leg]["user"] + O[leg]["sys"]; pc = P[leg]["user"] + P[leg]["sys"]
    print(f"{leg}: full_oracle_cpu={oc:.2f} full_phpr_cpu={pc:.2f} proprio={pc/oc:.3f} peak_phpr_MiB={P[leg].get('pf',0)/1048576:.1f}")
# S-146 p.5: replica PEAK-ONLY SENZA inserzione (az.rev. S-142 #2; osservativa, NESSUN gate)
pk = {l: P[l].get('pf',0)/1048576 for l in legs}
print("replica_peak_senza_inserzione (p.5): " +
      " ".join(f"{l}={pk[l]:.1f}" for l in legs))
lo = [l for l in legs if pk[l] <= 1825]; hi = [l for l in legs if pk[l] >= 1830]
if lo == ["leg1-on"] and len(hi) == 5:
    print("replica_peak lettura: leg1 BASSA (<=1825) e leg2-6 alte (>=1830) -> pattern S-140 RIPRODOTTO senza inserzione (coerente STATO-post-media; nessuna firma causale)")
elif len(hi) == 6:
    print("replica_peak lettura: 6/6 alte (>=1830) -> livello ALTO unico (il doppio livello NON si riproduce)")
elif len(lo) == 6:
    print("replica_peak lettura: 6/6 basse (<=1825) -> livello BASSO unico (il doppio livello NON si riproduce)")
else:
    print("replica_peak lettura: esito MISTO -> nessuna firma, si dichiara")
ocs = {l: O[l]["user"] + O[l]["sys"] for l in clean}
pcs = {l: P[l]["user"] + P[l]["sys"] for l in clean}
print("matrice full (gambe PULITE) phpr(riga)/oracle(colonna):")
for pl in clean:
    print("  " + "  ".join(f"{pl}/{ol}={pcs[pl]/ocs[ol]:.3f}" for ol in clean))
if clean:
    print(f"full_intervallo_PULITO_misto={min(pcs.values())/max(ocs.values()):.3f}-{max(pcs.values())/min(ocs.values()):.3f}  # companion (miscela config)")
    props = [pcs[l]/ocs[l] for l in clean]
    print(f"coppie_proprie_PULITE_miste={min(props):.3f}-{max(props):.3f} (N={len(props)})")
    pu = {l: P[l]["user"]/O[l]["user"] for l in clean}
    print(f"coppie_proprie_user_only_miste={min(pu.values()):.3f}-{max(pu.values()):.3f}")
# az.rev. S-131 #3: PER CONFIGURAZIONE — ON-ONLY = riferimento CANONICO (off PENSIONATA)
for cfg in ("on",):
    sub = [l for l in clean if l.endswith(f"-{cfg}")]
    if not sub:
        print(f"config {cfg}: NESSUNA gamba pulita"); continue
    so = {l: O[l]["user"] + O[l]["sys"] for l in sub}
    sp = {l: P[l]["user"] + P[l]["sys"] for l in sub}
    props = [sp[l]/so[l] for l in sub]
    canon = " CANONICO" if cfg == "on" else ""
    print(f"full_{cfg}_only_coppie_proprie={min(props):.3f}-{max(props):.3f} (N={len(props)}){canon}")
    print(f"full_{cfg}_only_intervallo={min(sp.values())/max(so.values()):.3f}-{max(sp.values())/min(so.values()):.3f}")
    if cfg == "on":
        # s184-criterio-coppia-t25.md p.4 (az.rev.3 S-149): GIUDIZIO CANONICO a
        # MEDIANA per finestra vs mediane storiche t1=1,799 t2=1,738 t3=1,789 t4=1,781 t5=1,757 t6=1,771 t7=1,795 t8=1,754 t9=1,767 t10=1,760 t11=1,765 t12=1,767 t13=1,763 t14=1,761 t15=1,746 t16=1,749 t17=1,776 t18=1,769 t19=1,772 t20=1,765 t21=1,744 t23=1,799 (t22 abortita) t24=1,770;
        # la banda-unione resta SOLO companion descrittivo.
        MED_LO, MED_HI = 1.738, 1.799
        med_t47 = statistics.median(props)
        print(f"mediana_t47={med_t47:.3f} (N={len(props)} coppie proprie ON PULITE; mediane storiche t1=1.799 t2=1.738 t3=1.789 t4=1.781 t5=1.757 t6=1.771 t7=1.795 t8=1.754 t9=1.767 t10=1.760 t11=1.765 t12=1.767 t13=1.763 t14=1.761 t15=1.746 t16=1.749 t17=1.776 t18=1.769 t19=1.772 t20=1.765 t21=1.744 t23=1.799 t24=1.770 t25=1.747 t26=1.751 t27=1.705 t28=1.646; riferimento stash s192 (notte m S-195, s192 contro s191): t24=1.770 t25=1.747 t26=1.751 t27=1.705 t28=1.646)")
        if MED_LO <= med_t47 <= MED_HI:
            print(f"giudizio_MEDIANA (canonico, criterio coppia-t25 p.4): COMPATIBILE (mediana in [{MED_LO}; {MED_HI}]) — stash s192 (notte m S-195, s192 contro s191) sotto-risoluzione su WP (dichiarato); vs t28=1.646: {'≤' if med_t47 <= 1.646 else '>'} (direzione, non cifra)")
        elif med_t47 < MED_LO:
            print(f"giudizio_MEDIANA (canonico, criterio coppia-t25 p.4): direzione GIU' SEGNALATA (mediana {med_t47:.3f} < {MED_LO}) — stash s192: coerente con stash s192 (notte m S-195, s192 contro s191) (attesa ≤0), magnitudine non ripartita")
        else:
            print(f"giudizio_MEDIANA (canonico, criterio coppia-t25 p.4): REGRESSIONE SEGNALATA (mediana {med_t47:.3f} > {MED_HI}) — in finestra pulita = REPERTO contro stash s192 (notte m S-195, s192 contro s191) (criterio coppia-t25 p.5: regola 4, indagine prima di ogni leva)")
        print(f"companion banda-unione (descrittivo): coppie in [1.722-1.823]: {sum(1 for r in props if 1.722 <= r <= 1.823)}/{len(props)}")
        # s140-criterio-pair.md p.4: FONDAZIONE banda ON-config (N>=5 gambe pulite)
        if len(props) >= 5:
            print(f"banda_ON_fondata={max(props)-min(props):.3f} (max-min di N={len(props)} coppie proprie ON PULITE; unione finestre nel verdetto di sessione)")
        else:
            print(f"banda_ON: N={len(props)} INSUFFICIENTE (<5 gambe pulite) — tentativo da integrare (criterio p.4)")
for leg in legs:
    mu = PM[leg]["user"] / OM[leg]["user"] if OM[leg].get("user") else -1
    mc = (PM[leg]["user"]+PM[leg]["sys"]) / (OM[leg]["user"]+OM[leg]["sys"])
    star = " (SEGNALATA)" if leg in flag_legs else ""
    print(f"media_{leg}: user_only_CANONICA={mu:.3f} user+sys_companion={mc:.3f}{star}")
# parita' per NOME (criterio p.7): media diff vuoto; full diff == SOLO wp_is_stream #2
exp = "> Tests_Functions::test_wp_is_stream with data set #2 ('ftp://example.com', true)"
for leg in legs:
    md = open(f"{out}/{T}-{leg}/media.failnames.diff", errors="replace").read().strip()
    fd = [l for l in open(f"{out}/{T}-{leg}/full.failnames.diff", errors="replace").read().splitlines()
          if l[:1] in "<>"]
    m_ok = "OK(vuoto)" if md == "" else "DIVERSO!"
    f_ok = "OK(solo wp_is_stream #2)" if fd == [exp] else f"DIVERSO! {fd}"
    print(f"parita_{leg}: media={m_ok} full={f_ok}")
# S-148 p.4 (az.rev. S-146 #3): test ordinato DERIVA peak<->rapporto —
# soglie PRE-REGISTRATE in s148-criterio-t2.md PRIMA dei dati t2;
# OSSERVATIVO, nessun gate. Spearman, N=6, critico 0,829 (alpha~0,05 unilat.).
def spearman(xs, ys):
    def rank(v):
        s = sorted(range(len(v)), key=lambda i: v[i])
        r = [0.0]*len(v)
        i = 0
        while i < len(s):
            j = i
            while j+1 < len(s) and v[s[j+1]] == v[s[i]]:
                j += 1
            for k in range(i, j+1):
                r[s[k]] = (i+j)/2 + 1
            i = j+1
        return r
    rx, ry = rank(xs), rank(ys)
    mx, my = sum(rx)/len(rx), sum(ry)/len(ry)
    num = sum((a-mx)*(b-my) for a, b in zip(rx, ry))
    dx = sum((a-mx)**2 for a in rx) ** 0.5
    dy = sum((b-my)**2 for b in ry) ** 0.5
    return num/(dx*dy) if dx and dy else 0.0
if len(clean) == 6:
    idx = [legs.index(l)+1 for l in clean]
    pks = [pk[l] for l in clean]
    rats = [pcs[l]/ocs[l] for l in clean]
    ra = spearman(idx, pks)
    rb = spearman(pks, rats)
    ca = ("DERIVA DISCENDENTE confermata" if ra <= -0.829 else
          ("DERIVA ASCENDENTE (opposta)" if ra >= 0.829 else "nessuna firma di deriva"))
    cb = ("ACCOPPIAMENTO peak<->rapporto confermato" if rb >= 0.829 else "accoppiamento NON confermato")
    print(f"deriva_test (s148 p.4, N=6 critico 0,829): rho_A(leg,peak)={ra:.3f} -> {ca}; rho_B(peak,rapporto)={rb:.3f} -> {cb}")
    if ra <= -0.829 and rb >= 0.829:
        print("deriva_firma: stato discendente correlato al rapporto (OSSERVATIVA, nessun gate)")
else:
    print(f"deriva_test: gambe pulite N={len(clean)} < 6 -> SOTTO-CAMPIONATO, nessuna soglia applicata (s148 p.4)")
PY
LS_END="$(ls_sentinel)"
{ echo "sentinella language-server inizio finestra (az.rev. S-157 #4): ${LS_START:-nessuno}"
  echo "sentinella language-server fine finestra: ${LS_END:-nessuno}"
} >> "$VERD"
echo "rc=$RC" > "$DONE"
step "DONE rc=$RC (fonte rc: $DONE)"
exit "$RC"
