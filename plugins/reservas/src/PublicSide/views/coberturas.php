<?php
if (!function_exists('aba_t')) {
  function aba_t($es, $en, $pt) {
    $l = function_exists('qtranxf_getLanguage') ? qtranxf_getLanguage() : 'es';
    return $l === 'en' ? $en : ($l === 'pt' ? $pt : $es);
  }
}
if (!function_exists('aba_cob_ev')) {
  // Fila de evento: estado (ok|fr|half|no), ícono svg, nombre, sublabel
  function aba_cob_ev(string $st, string $icon, string $name, string $sub): string {
    $off = $st === 'no' ? ' ac-off' : '';
    return '<div class="ac-ev' . $off . '"><span class="ac-ico ac-' . $st . '" aria-hidden="true">' . $icon
      . '</span><div><div class="ac-nm">' . $name . '</div><div class="ac-sub">' . $sub . '</div></div></div>';
  }
}

// Íconos (stroke currentColor; el color/fondo lo da la clase del círculo)
$ic_shield = '<svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>';
$ic_key    = '<svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="7.5" cy="15.5" r="3"/><path d="M10 13l8-8 2.5 2.5-2 2 1.5 1.5-2.5 2.5"/></svg>';
$ic_car    = '<svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 11l1.5-4h11L19 11"/><rect x="3" y="11" width="18" height="5" rx="1"/><circle cx="7.5" cy="16.5" r="1.3"/><circle cx="16.5" cy="16.5" r="1.3"/></svg>';
$ic_roll   = '<svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="21 3 21 9 15 9"/><path d="M20 13A8 8 0 1 1 7 6.5L21 9"/></svg>';
$ic_lock   = '<svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="5" y="11" width="14" height="10" rx="2"/><path d="M8 11V7a4 4 0 0 1 8 0v4"/></svg>';
$ic_person = '<svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="8" r="3"/><path d="M6.5 20a5.5 5.5 0 0 1 11 0"/></svg>';
$ic_card   = '<svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="5" width="20" height="14" rx="2"/><line x1="2" y1="10" x2="22" y2="10"/></svg>';
$ic_no     = '<svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"/><line x1="5.6" y1="5.6" x2="18.4" y2="18.4"/></svg>';

// Textos reutilizables
$t_rc       = aba_t('Responsabilidad civil', 'Third-party liability', 'Responsabilidade civil');
$t_rc_sub   = aba_t('Incluida hasta ARS $208.000.000', 'Included up to ARS $208,000,000', 'Incluída até ARS $208.000.000');
$t_cris     = aba_t('Cristales, parabrisas y cerraduras', 'Glass, windshield and locks', 'Vidros, para-brisa e fechaduras');
$t_incl     = aba_t('Incluido', 'Included', 'Incluído');
$t_parc     = aba_t('Daños parciales', 'Partial damage', 'Danos parciais');
$t_tot      = aba_t('Daños totales', 'Total damage', 'Danos totais');
$t_vuelco   = aba_t('Vuelco', 'Rollover', 'Capotamento');
$t_robo     = aba_t('Robo / tentativa de robo', 'Theft / attempted theft', 'Roubo / tentativa de roubo');
$t_airbag   = aba_t('Activación de airbags (por accidente)', 'Airbag deployment (accident)', 'Acionamento de airbags (por acidente)');
$t_neum     = aba_t('Rotura de neumáticos', 'Tyre damage', 'Rotura de pneus');
$t_nocub    = aba_t('No cubierto', 'Not covered', 'Não coberto');
$t_fmenor   = aba_t('Franquicia menor', 'Minor deductible', 'Franquia menor');
$t_fmayor   = aba_t('Franquicia mayor', 'Major deductible', 'Franquia maior');
$t_sinfr    = aba_t('Sin franquicia', 'No deductible', 'Sem franquia');
$t_r50menor = aba_t('Franquicia menor reducida 50%', 'Minor deductible reduced 50%', 'Franquia menor reduzida 50%');
$t_r50mayor = aba_t('Franquicia mayor reducida 50%', 'Major deductible reduced 50%', 'Franquia maior reduzida 50%');
$t_cardg    = aba_t('Garantía en tarjeta', 'Card guarantee', 'Garantia no cartão');
$t_reduce   = aba_t('Se reduce', 'Reduced', 'É reduzida');
?>
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Manrope:wght@600;700;800&family=Inter:wght@400;500;600&display=swap">
<style>
.acg {
  --bg:#fff; --surface:#fff; --panel:#eef1ea; --tint:#edf4e3;
  --fg:#17201a; --muted:#586375; --faint:#8a94a2; --border:#e3ead8;
  --accent:#679938; --accent-deep:#4f7a28; --amber:#d98b2b; --no:#b9c0a8;
  --shadow:0 1px 2px rgba(20,40,10,.04), 0 8px 24px rgba(20,40,10,.05);
  --fd:"Manrope", system-ui, sans-serif; --fb:"Inter", system-ui, sans-serif;
  font-family:var(--fb) !important; color:var(--fg); line-height:1.6; max-width:860px; margin:0 auto; text-align:left;
}
.acg * { box-sizing:border-box; }
.acg h2, .acg h3 { font-family:var(--fd) !important; margin:0 !important; line-height:1.15; color:var(--fg); padding:0; }
.acg p { margin:0; color:var(--muted); }
.acg ul { list-style:none !important; margin:0 !important; padding:0 !important; }
.acg li { margin:0; padding:0; list-style:none; }
.acg a { text-decoration:none; }

.acg .ac-lead { color:var(--muted); font-size:16px; margin:0 0 8px; max-width:62ch; }
.acg .ac-sec { margin-top:40px; }
.acg .ac-st { font-family:var(--fd) !important; font-weight:800; font-size:clamp(20px,4vw,27px); letter-spacing:-0.01em; margin:0 !important; }
.acg .ac-st::after { content:""; display:block; width:52px; height:4px; background:var(--accent); border-radius:2px; margin-top:10px; }

.acg .ac-legend { display:flex; flex-wrap:wrap; gap:12px 24px; margin:18px 0 14px; }
.acg .ac-lg { display:flex; align-items:center; gap:10px; font-size:14px; color:var(--muted); }
.acg .ac-ldot { width:22px; height:22px; border-radius:50%; flex:none; }
.acg .ac-ldot.ok { background:var(--accent); }
.acg .ac-ldot.half { background:var(--amber); }
.acg .ac-ldot.fr { background:var(--panel); border:1.5px solid var(--border); }
.acg .ac-ldot.no { background:transparent; border:1.5px dashed var(--border); }

.acg .ac-banner { display:flex; gap:11px; align-items:flex-start; background:var(--tint); border:1px solid var(--border); border-radius:12px; padding:14px 16px; margin:0 0 24px; font-size:14px; color:var(--fg); }
.acg .ac-banner svg { flex:none; color:var(--accent-deep); margin-top:1px; }
.acg .ac-banner strong { color:var(--fg); }

.acg .ac-cover { background:var(--surface); border:1px solid var(--border); border-radius:16px; padding:24px; box-shadow:var(--shadow); margin-bottom:18px; }
.acg .ac-cover.reco { border:2px solid var(--accent); }
.acg .ac-cover h3 { font-weight:800; font-size:22px; margin:0 0 6px !important; letter-spacing:-0.01em; }
.acg .ac-desc { color:var(--muted); font-size:14.5px; margin:0 0 16px; }
.acg .ac-badge { display:inline-block; font-family:var(--fd); font-size:11px; font-weight:800; letter-spacing:.06em; text-transform:uppercase; color:#fff; background:var(--accent); padding:5px 11px; border-radius:999px; margin-bottom:12px; }
.acg .ac-note { margin:16px 0 0; padding-top:16px; border-top:1px solid var(--border); color:var(--muted); font-size:13.5px; }
.acg .ac-cover strong, .acg .ac-note strong, .acg .ac-desc strong { color:var(--fg); }

.acg .ac-ev { display:flex; align-items:center; gap:13px; padding:8px 0; }
.acg .ac-ev + .ac-ev { border-top:1px solid var(--border); }
.acg .ac-ico { width:40px; height:40px; border-radius:50%; flex:none; display:grid; place-items:center; }
.acg .ac-ico.ac-ok { background:var(--accent); color:#fff; }
.acg .ac-ico.ac-fr { background:var(--panel); color:var(--faint); }
.acg .ac-ico.ac-half { background:var(--amber); color:#fff; }
.acg .ac-ico.ac-no { background:transparent; border:1.5px dashed var(--border); color:var(--no); }
.acg .ac-nm { font-family:var(--fd); font-weight:700; font-size:15px; color:var(--fg); }
.acg .ac-sub { font-size:12.5px; color:var(--muted); margin-top:1px; }
.acg .ac-off .ac-nm { color:var(--muted); }

.acg .ac-card { background:var(--surface); border:1px solid var(--border); border-radius:16px; padding:24px; box-shadow:var(--shadow); margin-top:18px; }
.acg .ac-card p { margin:0 0 12px; color:var(--muted); font-size:14.5px; }
.acg .ac-card p:last-child { margin-bottom:0; }
.acg .ac-card strong { color:var(--fg); }
.acg .ac-lim { list-style:none !important; margin:10px 0 0 !important; padding:14px 16px !important; background:var(--tint); border-radius:12px; display:flex; flex-direction:column; gap:10px; }
.acg .ac-lim li { display:flex; justify-content:space-between; align-items:baseline; gap:14px; font-size:14px; }
.acg .ac-lim .k { color:var(--muted); } .acg .ac-lim .v { font-family:var(--fd); font-weight:700; color:var(--fg); white-space:nowrap; }
.acg .ac-b { display:flex; flex-direction:column; gap:14px; }
.acg .ac-b li { position:relative; padding-left:20px; font-size:14.5px; color:var(--muted); }
.acg .ac-b li::before { content:""; position:absolute; left:0; top:9px; width:8px; height:8px; border-radius:50%; background:var(--accent); }
.acg .ac-b strong { color:var(--fg); }
.acg .ac-warn { display:flex; flex-direction:column; gap:16px; }
.acg .ac-warn li { display:flex; gap:12px; font-size:14px; color:var(--muted); }
.acg .ac-warn svg { flex:none; color:var(--amber); margin-top:1px; }
.acg .ac-warn strong { color:var(--fg); }

.acg .ac-quote { background:var(--surface); border:1px solid var(--border); border-radius:16px; padding:28px 24px; box-shadow:var(--shadow); margin-top:18px; text-align:center; }
.acg .ac-quote p { color:var(--muted); font-size:14.5px; max-width:48ch; margin:0 auto 20px; }
.acg .ac-cta { display:inline-flex; align-items:center; gap:9px; background:var(--accent); color:#fff !important; font-family:var(--fd); font-weight:700; font-size:15px; padding:14px 24px; border-radius:10px; text-decoration:none !important; }
.acg .ac-cta svg { color:#fff; }

.acg .ac-tablewrap { overflow-x:auto; margin-top:6px; }
.acg .ac-tbl { width:100%; border-collapse:collapse; font-size:14px; min-width:440px; }
.acg .ac-tbl th, .acg .ac-tbl td { text-align:left; padding:11px 14px; border-bottom:1px solid var(--border); }
.acg .ac-tbl thead th { font-family:var(--fd); font-size:11.5px; text-transform:uppercase; letter-spacing:.04em; color:var(--muted); font-weight:700; }
.acg .ac-tbl tbody td { color:var(--fg); }
.acg .ac-tbl tbody td:first-child { font-family:var(--fd); font-weight:800; color:var(--accent-deep); }
.acg .ac-tbl td.num { font-variant-numeric:tabular-nums; white-space:nowrap; }
.acg .ac-tbl tbody tr:last-child td { border-bottom:0; }
.acg .ac-micro { font-size:12.5px; color:var(--faint); margin-top:12px; }

.acg .ac-foot { margin-top:40px; color:var(--faint); font-size:12.5px; }
@media (max-width:480px){ .acg .ac-cover, .acg .ac-card, .acg .ac-quote { padding:20px; } }
</style>

<div class="acg">

  <p class="ac-lead"><?php echo aba_t(
    'Qué incluye tu alquiler en ABA Rent a Car: seguros, coberturas opcionales y garantía para alquilar el auto.',
    'What your rental includes at ABA Rent a Car: insurance, optional coverage and the guarantee required to rent the car.',
    'O que seu aluguel inclui na ABA Rent a Car: seguros, coberturas opcionais e garantia para alugar o carro.'
  ); ?></p>

  <!-- COBERTURAS -->
  <section class="ac-sec">
    <h2 class="ac-st"><?php echo aba_t('Coberturas', 'Coverage', 'Coberturas'); ?></h2>

    <div class="ac-legend">
      <span class="ac-lg"><span class="ac-ldot ok"></span> <?php echo aba_t('Cobertura sin franquicia', 'Coverage with no deductible', 'Cobertura sem franquia'); ?></span>
      <span class="ac-lg"><span class="ac-ldot half"></span> <?php echo aba_t('Franquicia reducida (PLUS)', 'Reduced deductible (PLUS)', 'Franquia reduzida (PLUS)'); ?></span>
      <span class="ac-lg"><span class="ac-ldot fr"></span> <?php echo aba_t('Con franquicia a cargo del cliente', 'With deductible payable by the customer', 'Com franquia a cargo do cliente'); ?></span>
      <span class="ac-lg"><span class="ac-ldot no"></span> <?php echo aba_t('No cubierto por ninguna cobertura', 'Not covered by any coverage', 'Não coberto por nenhuma cobertura'); ?></span>
    </div>

    <div class="ac-banner">
      <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/><polyline points="9 11.5 11.2 13.7 15 9.5"/></svg>
      <span><?php echo aba_t(
        'En <strong>todas las coberturas</strong> se incluye rotura de cristales, parabrisas y cerraduras. <strong>Ninguna cubre rotura de neumáticos.</strong>',
        'All coverage levels include breakage of glass, windshield and locks. <strong>None covers tyre damage.</strong>',
        'Todas as coberturas incluem quebra de vidros, para-brisa e fechaduras. <strong>Nenhuma cobre a rotura de pneus.</strong>'
      ); ?></span>
    </div>

    <!-- BASE -->
    <article class="ac-cover">
      <h3><?php echo aba_t('Base', 'Base', 'Base'); ?></h3>
      <p class="ac-desc"><?php echo aba_t(
        'Incluida en toda tarifa. Cubre los eventos principales con una <strong>franquicia (deducible) a cargo del conductor</strong>. La franquicia <strong>menor</strong> aplica a daños parciales; la <strong>mayor</strong>, a daños totales, vuelco, robo y activación de airbags.',
        'Included in every rate. Covers the main events with a <strong>deductible payable by the driver</strong>. The <strong>minor</strong> deductible applies to partial damage; the <strong>major</strong> one to total damage, rollover, theft and airbag deployment.',
        'Incluída em toda tarifa. Cobre os eventos principais com uma <strong>franquia (dedutível) a cargo do condutor</strong>. A franquia <strong>menor</strong> aplica-se a danos parciais; a <strong>maior</strong>, a danos totais, capotamento, roubo e acionamento de airbags.'
      ); ?></p>
      <?php
        echo aba_cob_ev('ok', $ic_shield, $t_rc, $t_rc_sub);
        echo aba_cob_ev('ok', $ic_key, $t_cris, $t_incl);
        echo aba_cob_ev('fr', $ic_car, $t_parc, $t_fmenor);
        echo aba_cob_ev('fr', $ic_car, $t_tot, $t_fmayor);
        echo aba_cob_ev('fr', $ic_roll, $t_vuelco, $t_fmayor);
        echo aba_cob_ev('fr', $ic_lock, $t_robo, $t_fmayor);
        echo aba_cob_ev('fr', $ic_person, $t_airbag, $t_fmayor);
        echo aba_cob_ev('no', $ic_no, $t_neum, $t_nocub);
      ?>
      <p class="ac-note"><?php echo aba_t(
        'El titular responde ante los daños hasta el monto de franquicia que corresponda a la categoría reservada.',
        'The renter is liable for damage up to the deductible amount corresponding to the booked category.',
        'O titular responde pelos danos até o valor da franquia correspondente à categoria reservada.'
      ); ?></p>
    </article>

    <!-- PLUS -->
    <article class="ac-cover">
      <h3><?php echo aba_t('Seguro PLUS', 'PLUS Insurance', 'Seguro PLUS'); ?></h3>
      <p class="ac-desc"><?php echo aba_t(
        'Suma a la Base una <strong>reducción del 50% de la franquicia</strong>, tanto la menor como la mayor. Adicional con cargo por día.',
        'Adds to Base a <strong>50% reduction of the deductible</strong>, both minor and major. Optional, charged per day.',
        'Soma à Base uma <strong>redução de 50% da franquia</strong>, tanto a menor como a maior. Adicional com custo por dia.'
      ); ?></p>
      <?php
        echo aba_cob_ev('ok', $ic_shield, $t_rc, $t_rc_sub);
        echo aba_cob_ev('ok', $ic_key, $t_cris, $t_incl);
        echo aba_cob_ev('half', $ic_car, $t_parc, $t_r50menor);
        echo aba_cob_ev('half', $ic_car, $t_tot, $t_r50mayor);
        echo aba_cob_ev('half', $ic_roll, $t_vuelco, $t_r50mayor);
        echo aba_cob_ev('half', $ic_lock, $t_robo, $t_r50mayor);
        echo aba_cob_ev('half', $ic_person, $t_airbag, $t_r50mayor);
        echo aba_cob_ev('no', $ic_no, $t_neum, $t_nocub);
      ?>
      <p class="ac-note"><?php echo aba_t(
        'Ideal para bajar el riesgo sin pasar a cobertura total.',
        'Ideal to lower your risk without going to full coverage.',
        'Ideal para reduzir o risco sem passar à cobertura total.'
      ); ?></p>
    </article>

    <!-- TOTAL -->
    <article class="ac-cover reco">
      <span class="ac-badge"><?php echo aba_t('Recomendada', 'Recommended', 'Recomendada'); ?></span>
      <h3><?php echo aba_t('Seguro TOTAL — Franquicia cero', 'TOTAL Insurance — Zero deductible', 'Seguro TOTAL — Franquia zero'); ?></h3>
      <p class="ac-desc"><?php echo aba_t(
        'La cobertura más completa: <strong>reduce un 100% la franquicia</strong> (menor y mayor) en los eventos cubiertos. Adicional con cargo por día.',
        'The most complete coverage: <strong>reduces the deductible by 100%</strong> (minor and major) on covered events. Optional, charged per day.',
        'A cobertura mais completa: <strong>reduz 100% a franquia</strong> (menor e maior) nos eventos cobertos. Adicional com custo por dia.'
      ); ?></p>
      <?php
        echo aba_cob_ev('ok', $ic_shield, $t_rc, $t_rc_sub);
        echo aba_cob_ev('ok', $ic_key, $t_cris, $t_incl);
        echo aba_cob_ev('ok', $ic_car, $t_parc, $t_sinfr);
        echo aba_cob_ev('ok', $ic_car, $t_tot, $t_sinfr);
        echo aba_cob_ev('ok', $ic_roll, $t_vuelco, $t_sinfr);
        echo aba_cob_ev('ok', $ic_lock, $t_robo, $t_sinfr);
        echo aba_cob_ev('ok', $ic_person, $t_airbag, $t_sinfr);
        echo aba_cob_ev('no', $ic_no, $t_neum, $t_nocub);
      ?>
      <p class="ac-note"><?php echo aba_t(
        'Es la que recomendamos: el cliente queda <strong>liberado de responsabilidad por la franquicia</strong> en daños parciales o totales. Menos trámites y menos gastos imprevistos.',
        'The one we recommend: the customer is <strong>released from liability for the deductible</strong> on partial or total damage. Fewer formalities and fewer unexpected costs.',
        'É a que recomendamos: o cliente fica <strong>liberado de responsabilidade pela franquia</strong> em danos parciais ou totais. Menos trâmites e menos gastos imprevistos.'
      ); ?></p>
    </article>
  </section>

  <!-- RESPONSABILIDAD CIVIL -->
  <section class="ac-sec">
    <h2 class="ac-st"><?php echo aba_t('Responsabilidad civil', 'Third-party liability', 'Responsabilidade civil'); ?></h2>
    <div class="ac-card">
      <p><?php echo aba_t(
        'La tarifa incluye la cobertura obligatoria de responsabilidad civil hacia terceros por un máximo de <strong>ARS $208.000.000</strong>. ABA Rent a Car proporciona los límites establecidos por la ley, tal como se establece en la solicitud de alquiler al momento de efectuarla.',
        'The rate includes the mandatory third-party liability coverage up to a maximum of <strong>ARS $208,000,000</strong>. ABA Rent a Car provides the limits established by law, as stated in the rental agreement at the time it is made.',
        'A tarifa inclui a cobertura obrigatória de responsabilidade civil a terceiros por um máximo de <strong>ARS $208.000.000</strong>. A ABA Rent a Car fornece os limites estabelecidos por lei, conforme a solicitação de aluguel no momento de efetuá-la.'
      ); ?></p>
      <p style="margin-top:18px;"><strong><?php echo aba_t('En el exterior (Mercosur y Chile).', 'Abroad (Mercosur and Chile).', 'No exterior (Mercosul e Chile).'); ?></strong> <?php echo aba_t(
        'Cuando el vehículo circula fuera de Argentina, dentro de los países del Mercosur y Chile, la responsabilidad civil hacia terceros aplica con estos límites:',
        'When the vehicle travels outside Argentina, within Mercosur countries and Chile, third-party liability applies with these limits:',
        'Quando o veículo circula fora da Argentina, dentro dos países do Mercosul e Chile, a responsabilidade civil a terceiros aplica-se com estes limites:'
      ); ?></p>
      <ul class="ac-lim">
        <li><span class="k"><?php echo aba_t('Responsabilidad civil', 'Third-party liability', 'Responsabilidade civil'); ?></span><span class="v"><?php echo aba_t('USD 40.000 / persona', 'USD 40,000 / person', 'USD 40.000 / pessoa'); ?></span></li>
        <li><span class="k"><?php echo aba_t('Daños materiales', 'Property damage', 'Danos materiais'); ?></span><span class="v">USD 20.000</span></li>
        <li><span class="k"><?php echo aba_t('Tope máximo por evento', 'Maximum cap per event', 'Teto máximo por evento'); ?></span><span class="v">USD 200.000</span></li>
      </ul>
      <p style="margin-top:12px;"><?php echo aba_t(
        'La salida del vehículo al exterior debe ser autorizada previamente por ABA Rent a Car y declarada en la solicitud de alquiler.',
        'Taking the vehicle abroad must be authorized in advance by ABA Rent a Car and declared in the rental agreement.',
        'A saída do veículo ao exterior deve ser autorizada previamente pela ABA Rent a Car e declarada na solicitação de aluguel.'
      ); ?></p>
    </div>
  </section>

  <!-- GARANTÍAS -->
  <section class="ac-sec">
    <h2 class="ac-st"><?php echo aba_t('Garantías', 'Guarantees', 'Garantias'); ?></h2>
    <div class="ac-card">
      <ul class="ac-b">
        <li><?php echo aba_t(
          'Como garantía del alquiler se solicita una <strong>autorización en tarjeta de crédito</strong>, que debe presentarse <strong>físicamente al momento de la entrega del vehículo</strong>.',
          'As a rental guarantee, a <strong>credit card authorization</strong> is required, which must be presented <strong>physically when the vehicle is handed over</strong>.',
          'Como garantia do aluguel solicita-se uma <strong>autorização no cartão de crédito</strong>, que deve ser apresentada <strong>fisicamente no momento da entrega do veículo</strong>.'
        ); ?></li>
        <li><?php echo aba_t(
          'Debe ser una <strong>tarjeta bancarizada</strong> y el titular debe ser quien firma la solicitud de alquiler.',
          'It must be a <strong>bank-issued card</strong> and the cardholder must be the person signing the rental agreement.',
          'Deve ser um <strong>cartão bancarizado</strong> e o titular deve ser quem assina a solicitação de aluguel.'
        ); ?></li>
        <li><?php echo aba_t(
          '<strong>No se aceptan</strong> tarjetas digitales, virtuales, recargables, con código dinámico, ni emitidas por bancos virtuales o no bancarizados.',
          '<strong>Not accepted:</strong> digital, virtual, rechargeable or dynamic-code cards, nor those issued by virtual or non-banking institutions.',
          '<strong>Não se aceitam</strong> cartões digitais, virtuais, recarregáveis, com código dinâmico, nem emitidos por bancos virtuais ou não bancarizados.'
        ); ?></li>
        <li><?php echo aba_t(
          'La tarjeta se solicita <strong>para todas las coberturas por igual</strong>, sin distinción.',
          'The card is required <strong>for all coverage levels equally</strong>, with no distinction.',
          'O cartão é solicitado <strong>para todas as coberturas por igual</strong>, sem distinção.'
        ); ?></li>
      </ul>
    </div>
  </section>

  <!-- ACLARACIONES -->
  <section class="ac-sec">
    <h2 class="ac-st"><?php echo aba_t('Aclaraciones', 'Notes', 'Observações'); ?></h2>
    <div class="ac-card" style="background:var(--panel);">
      <ul class="ac-warn">
        <?php $ic_warn = '<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="13"/><line x1="12" y1="16.5" x2="12.01" y2="16.5"/></svg>'; ?>
        <li><?php echo $ic_warn; ?><span><?php echo aba_t(
          'La rotura de neumáticos <strong>no está cubierta</strong> por ninguna de las coberturas.',
          'Tyre damage is <strong>not covered</strong> by any of the coverage levels.',
          'A rotura de pneus <strong>não está coberta</strong> por nenhuma das coberturas.'
        ); ?></span></li>
        <li><?php echo $ic_warn; ?><span><?php echo aba_t(
          'Las coberturas <strong>no aplican</strong> en casos de conducción imprudente, alcoholemia positiva o circulación por caminos de ripio no aptos para el vehículo alquilado.',
          'Coverage <strong>does not apply</strong> in cases of reckless driving, a positive breathalyzer test, or driving on gravel roads not suitable for the rented vehicle.',
          'As coberturas <strong>não se aplicam</strong> em casos de condução imprudente, alcoolemia positiva ou circulação por estradas de cascalho não adequadas para o veículo alugado.'
        ); ?></span></li>
        <li><?php echo $ic_warn; ?><span><?php echo aba_t(
          'Los montos de las franquicias y de los seguros adicionales <strong>pueden ser actualizados al momento de retirar el vehículo</strong>, conforme a las condiciones de la solicitud de alquiler vigentes al retiro.',
          'Deductible amounts and optional insurance prices <strong>may be updated when the vehicle is picked up</strong>, in accordance with the rental conditions in force at that time.',
          'Os valores das franquias e dos seguros adicionais <strong>podem ser atualizados no momento de retirar o veículo</strong>, conforme as condições da solicitação de aluguel vigentes na retirada.'
        ); ?></span></li>
        <li><?php echo $ic_warn; ?><span><?php echo aba_t(
          'En caso de <strong>daños por causas climáticas</strong> (granizo, inundaciones, etc.) se deberá abonar hasta la franquicia establecida. Las coberturas adicionales no incluyen estos conceptos.',
          'In case of <strong>weather-related damage</strong> (hail, floods, etc.) the established deductible must be paid. Optional coverage does not include these items.',
          'Em caso de <strong>danos por causas climáticas</strong> (granizo, inundações, etc.) deverá ser pago até a franquia estabelecida. As coberturas adicionais não incluem estes conceitos.'
        ); ?></span></li>
        <li><?php echo $ic_warn; ?><span><?php echo aba_t(
          'Las pólizas de cobertura siempre están sujetas a cambios según la regulación de la <strong>Superintendencia de Seguros</strong>. Verificá al momento de alquilar.',
          'Insurance policies are always subject to change according to the regulations of the <strong>Insurance Superintendence</strong>. Please verify at the time of renting.',
          'As apólices de cobertura estão sempre sujeitas a alterações segundo a regulação da <strong>Superintendência de Seguros</strong>. Verifique no momento de alugar.'
        ); ?></span></li>
      </ul>
    </div>
  </section>

  <!-- MONTOS -->
  <section class="ac-sec">
    <h2 class="ac-st"><?php echo aba_t('Montos de franquicias y garantías', 'Deductible and guarantee amounts', 'Valores de franquias e garantias'); ?></h2>
    <?php $franquicias = isset($franquicias) && is_array($franquicias) ? $franquicias : []; ?>
    <?php if ($franquicias): ?>
    <div class="ac-card">
      <p><?php echo aba_t(
        'Franquicia (deducible) a cargo del cliente según la categoría del vehículo.',
        'Deductible payable by the customer according to the vehicle category.',
        'Franquia (dedutível) a cargo do cliente conforme a categoria do veículo.'
      ); ?></p>
      <div class="ac-tablewrap">
        <table class="ac-tbl">
          <thead><tr>
            <th><?php echo aba_t('Categoría', 'Category', 'Categoria'); ?></th>
            <th><?php echo aba_t('Franquicia menor (daños parciales)', 'Minor deductible (partial damage)', 'Franquia menor (danos parciais)'); ?></th>
            <th><?php echo aba_t('Franquicia mayor (daños totales)', 'Major deductible (total damage)', 'Franquia maior (danos totais)'); ?></th>
          </tr></thead>
          <tbody>
            <?php foreach ($franquicias as $f): ?>
            <tr>
              <td><?php echo esc_html($f['categoria']); ?></td>
              <td class="num">$ <?php echo number_format((float) $f['menor'], 0, ',', '.'); ?></td>
              <td class="num">$ <?php echo number_format((float) $f['mayor'], 0, ',', '.'); ?></td>
            </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
      <p class="ac-micro"><?php echo aba_t(
        'Los montos pueden actualizarse al momento del retiro. La franquicia mayor aplica a daños totales, vuelco, robo y activación de airbags.',
        'Amounts may be updated at pickup. The major deductible applies to total damage, rollover, theft and airbag deployment.',
        'Os valores podem ser atualizados na retirada. A franquia maior aplica-se a danos totais, capotamento, roubo e acionamento de airbags.'
      ); ?></p>
    </div>
    <?php else: ?>
    <div class="ac-quote">
      <p><?php echo aba_t(
        'Los montos de franquicia y garantía dependen de la categoría del vehículo y de las condiciones vigentes al momento del retiro.',
        'Deductible and guarantee amounts depend on the vehicle category and the conditions in force at the time of pickup.',
        'Os valores de franquia e garantia dependem da categoria do veículo e das condições vigentes no momento da retirada.'
      ); ?></p>
      <a class="ac-cta" href="<?php echo esc_url(home_url('/')); ?>"><?php echo aba_t('Solicitar cotización', 'Request a quote', 'Solicitar cotação'); ?>
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="13 6 19 12 13 18"/></svg>
      </a>
    </div>
    <?php endif; ?>
  </section>

  <p class="ac-foot"><?php echo aba_t(
    'ABA Rent a Car · Información general sobre coberturas y garantías. Las condiciones definitivas son las de la solicitud de alquiler vigente al momento del retiro del vehículo.',
    'ABA Rent a Car · General information about coverage and guarantees. The definitive conditions are those of the rental agreement in force at the time the vehicle is picked up.',
    'ABA Rent a Car · Informação geral sobre coberturas e garantias. As condições definitivas são as da solicitação de aluguel vigente no momento da retirada do veículo.'
  ); ?></p>

</div>
