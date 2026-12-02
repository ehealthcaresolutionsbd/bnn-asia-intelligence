/* BNN Asia Intelligence – interactive views. Vanilla JS, no dependencies (~12 KB). */
(function () {
  'use strict';
  var CFG = window.BNN_INTEL || { endpoint: '/wp-json/bnn-intel/v1/data', countryBase: '/country-intelligence/' };
  var cache = {};

  function api(path, params) {
    var q = new URLSearchParams(Object.assign({ path: path }, params || {}));
    var url = CFG.endpoint + (CFG.endpoint.indexOf('?') > -1 ? '&' : '?') + q.toString();
    if (!cache[url]) {
      var h = { Accept: 'application/json' };
      if (CFG.nonce) h['X-WP-Nonce'] = CFG.nonce;
      cache[url] = fetch(url, { headers: h, credentials: 'same-origin' }).then(function (r) {
        if (!r.ok) throw new Error('HTTP ' + r.status);
        return r.json();
      });
    }
    return cache[url];
  }
  function esc(s) {
    return String(s == null ? '' : s).replace(/[&<>"']/g, function (c) {
      return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c];
    });
  }
  function el(html) { var d = document.createElement('div'); d.innerHTML = html.trim(); return d.firstChild; }
  function fmt(v, d) { return v == null ? '–' : Number(v).toLocaleString(undefined, { maximumFractionDigits: d == null ? 2 : d }); }
  function date(s) { return s ? new Date(s).toLocaleDateString(undefined, { year: 'numeric', month: 'short', day: 'numeric' }) : ''; }
  function refLabel(s) {
    return String(s || '').replace(/^GOV_WGI_\w+\.EST /, 'WGI ').replace(/^WEO \w+ /, 'IMF WEO ')
      .replace(/^(SP|NY|SI)\.[\w.]+ /, 'World Bank ').replace(/^HDI /, 'UNDP HDI ').replace(/^BNN /, 'BNN verified ');
  }
  function ci() { return ''; }
  function ciOld(r) {
    var c = r && r.score_ci;
    return (c && c.length === 2 && c[0] != null) ? '<small class="bnn-i-ci" title="90% uncertainty range">' + fmt(c[0], 1) + '–' + fmt(c[1], 1) + '</small>' : '';
  }
  function rankRange() { return ''; }
  function rankRangeOld(r) {
    var ri = r && r.rank_interval;
    return (ri && ri.length === 2 && ri[0] != null && ri[0] !== ri[1]) ? '<small class="bnn-i-ci" title="Plausible rank range given data uncertainty">range ' + ri[0] + '–' + ri[1] + '</small>' : '';
  }
  function editorial() { return ''; }
  function editorialOld(r) {
    var e = r && r.editorial;
    if (!e || !e.length) return '';
    return e.map(function (x) { return '<span class="bnn-i-badge bnn-i-ed" title="' + esc(x.reason) + '">editor ' + esc(x.kind) + '</span>'; }).join(' ');
  }
  function previewPanel(root, type) {
    var survey = esc(CFG.surveyUrl || '/country-survey/');
    root.innerHTML = '<div class="bnn-i-skeleton"></div>';
    Promise.all([api('methodology/').catch(function () { return {}; }), api('countries/').catch(function () { return []; })]).then(function (res) {
      var m = res[0] || {}, list = res[1] || [], vol = m.data_volume || {}, nInd = (m.indicators || []).length, nCat = ((m.methodology || {}).weights || []).length;
      var c = null;
      if (type === 'country' && root.dataset.slug) list.forEach(function (x) { if (x.slug === root.dataset.slug) c = x; });
      var head = c ?
        '<header class="bnn-i-hero"><div><span class="bnn-i-eyebrow">' + esc(c.region || 'Asia') + ' · Country intelligence 2026</span>' +
        '<h1><span class="bnn-i-flag big">' + esc(c.flag_emoji || '') + '</span> ' + esc(c.name) + '</h1>' +
        (c.capital ? '<p class="bnn-i-meta">Capital: ' + esc(c.capital) + '</p>' : '') + '</div>' +
        '<div class="bnn-i-kpi"><span>BNN Asia Index 2026</span><b class="na">In progress</b><em>Final result not yet submitted</em></div></header>' : '';
      root.innerHTML = head +
        '<div class="bnn-i-preview"><span class="bnn-i-eyebrow">BNN Asia Index 2026 · Assessment in progress</span>' +
        '<h2>' + (c ? 'The 2026 assessment of ' + esc(c.name) + ' is under way' : 'The 2026 country assessments are under way') + '</h2>' +
        '<p>' + esc(CFG.releaseNote || '') + '</p>' +
        '<p>BNN Asia’s research team, together with members, correspondents and country advisors in every Asian country, is combining a human survey with large-scale data analysis. Final scores, rankings and country reports are published only after every country has been reviewed by our editorial board.</p></div>' +
        '<div class="bnn-i-counts">' +
        '<div><b>' + (list.length || 48) + '</b><span>Asian countries assessed</span></div>' +
        (vol.events_in_countries ? '<div><b>' + fmt(vol.events_in_countries, 0) + '</b><span>news events analysed in 2026</span></div>' : '') +
        (vol.source_articles ? '<div><b>' + fmt(vol.source_articles, 0) + '</b><span>source articles processed</span></div>' : '') +
        (vol.days_ingested ? '<div><b>' + fmt(vol.days_ingested, 0) + '</b><span>days of daily monitoring</span></div>' : '') +
        (nInd ? '<div><b>' + nInd + '</b><span>indicators across ' + (nCat || 6) + ' categories</span></div>' : '') + '</div>' +
        '<h2 class="bnn-i-h2">How the assessment is produced</h2><div class="bnn-i-pillars">' +
        '<div class="bnn-i-card"><span class="bnn-i-eyebrow">01 · Human survey</span><h3>Country Assessment Survey</h3><p>Members, journalists, correspondents and experts in each country answer a structured 40-question survey about media freedom, safety, access to information, rule of law and governance.</p><p><a href="' + survey + '">Take part →</a></p></div>' +
        '<div class="bnn-i-card"><span class="bnn-i-eyebrow">02 · Big-data analysis</span><h3>Daily media monitoring</h3><p>Our data pipeline processes the global news-event record every day and classifies events such as attacks on journalists, arrests, protest repression and censorship in every Asian country.</p></div>' +
        '<div class="bnn-i-card"><span class="bnn-i-eyebrow">03 · Verified records</span><h3>Incidents & official statistics</h3><p>Cases documented and verified by BNN Asia, together with official statistics from sources such as the World Bank and UNDP, complete the evidence for each country.</p></div></div>' +
        '<div class="bnn-i-join"><div><span class="bnn-i-eyebrow">Get involved</span><h2>' + (c ? 'Do you live or work in ' + esc(c.name) + '?' : 'Help us assess your country') + '</h2><p>Your experience helps BNN Asia build an accurate picture of press freedom and human rights. Join the Country Assessment Survey or become a member of our network.</p></div>' +
        '<div class="bnn-i-join__cta"><a class="bnn-i-btn" href="' + survey + '">Join the country survey</a><a class="bnn-i-btn bnn-i-btn--line" href="/methodology/">Read the methodology</a></div></div>';
    });
  }
  function previewBanner() {
    return CFG.previewer ? '<div class="bnn-i-previewbar">Preview – these results are visible to BNN Asia editors only. Visitors see the release note until results are switched to Public in Settings → BNN Intelligence.</div>' : '';
  }
  function reportLinks(r) {
    var a = CFG.reportAccess || 'read', out = [];
    if ((a === 'read' || a === 'both') && r.html_url) out.push('<a href="' + esc(r.html_url) + '" target="_blank" rel="noopener">Read the report</a>');
    if ((a === 'download' || a === 'both') && r.pdf_url) out.push('<a href="' + esc(r.pdf_url) + '" target="_blank" rel="noopener">Download PDF</a>');
    return '<li><strong>' + esc(r.title) + '</strong>' + (out.length ? ' · ' + out.join(' · ') : '') + '</li>';
  }
  function countryUrl(slug) { return CFG.countryBase + slug + '/'; }
  function badge() { return ''; }
  function change(n) {
    if (n == null) return '<span class="bnn-i-chg">–</span>';
    if (n > 0) return '<span class="bnn-i-chg up" title="Up ' + n + '">▲ ' + n + '</span>';
    if (n < 0) return '<span class="bnn-i-chg down" title="Down ' + (-n) + '">▼ ' + (-n) + '</span>';
    return '<span class="bnn-i-chg">＝</span>';
  }
  function bar(v) { var w = Math.max(0, Math.min(100, v || 0)); return '<span class="bnn-i-bar"><i style="width:' + w + '%"></i></span>'; }
  function fail(root, msg) { root.innerHTML = '<div class="bnn-i-empty">' + esc(msg || 'Data is temporarily unavailable. Please try again shortly.') + '</div>'; }
  function freshness(ts) {
    if (!ts) return '';
    var days = Math.round((Date.now() - new Date(ts)) / 864e5);
    var cls = days <= 7 ? 'fresh' : days <= 45 ? 'aging' : 'stale';
    return '<span class="bnn-i-fresh ' + cls + '" title="Last data update">● Updated ' + esc(date(ts)) + '</span>';
  }

  /* ---------- Ranking table ---------- */
  function ranking(root) {
    var params = root.dataset.category ? { category: root.dataset.category } : {};
    api('ranking/', params).then(function (d) {
      if (!d.results || !d.results.length) return fail(root, d.message || 'The ' + (d.period || '') + ' ranking has not been published yet. Rankings are released only after data verification.');
      var rows = d.results, regions = {};
      rows.forEach(function (r) { regions[r.country.region] = 1; });
      var m = d.snapshot.methodology;
      root.innerHTML =
        '<div class="bnn-i-head"><div><span class="bnn-i-eyebrow">' + esc(d.label) + '</span>' +
        '<p class="bnn-i-meta">Period ' + esc(d.period) + ' · Methodology v' + esc(m.version) + ' (' + esc(m.mode) + ' weighting) · Published ' + esc(date(d.snapshot.published_at)) + '</p></div>' +
        '<div class="bnn-i-tools"><input type="search" placeholder="Search country…" aria-label="Search country">' +
        '<select aria-label="Region"><option value="">All regions</option>' + Object.keys(regions).sort().map(function (r) { return '<option>' + esc(r) + '</option>'; }).join('') + '</select></div></div>' +
        '<div class="bnn-i-scroll"><table class="bnn-i-table"><thead><tr>' +
        '<th data-k="rank">Rank</th><th data-k="name">Country</th><th data-k="score">Score</th><th data-k="chg">Change</th><th data-k="cov">Data coverage</th></tr></thead><tbody></tbody></table></div>' +
        '<p class="bnn-i-note">' + (CFG.openData ? '<a class="bnn-i-dl" href="' + esc((CFG.apiPublic || '') + 'ranking.csv' + (root.dataset.category ? '?category=' + encodeURIComponent(root.dataset.category) : '')) + '">Download this ranking (CSV)</a> · ' : '') + '<a href="/methodology/">How the index is produced</a></p><p class="bnn-i-note">Countries are ranked only when enough verified evidence is available; others are listed as “Not ranked” until their assessment is complete.</p>';
      var tbody = root.querySelector('tbody'), q = root.querySelector('input'), sel = root.querySelector('select');
      var sortKey = 'rank', dir = 1;
      function key(r) {
        return { rank: r.rank || 1e9, name: r.country.name, score: -(r.score == null ? -1 : r.score), chg: -(r.position_change || 0), cov: -r.coverage }[sortKey];
      }
      function draw() {
        var t = q.value.toLowerCase(), reg = sel.value;
        var list = rows.filter(function (r) { return (!t || r.country.name.toLowerCase().indexOf(t) > -1) && (!reg || r.country.region === reg); })
          .sort(function (a, b) { var x = key(a), y = key(b); return (x > y ? 1 : x < y ? -1 : 0) * dir; });
        tbody.innerHTML = list.map(function (r) {
          return '<tr class="' + (r.is_ranked ? '' : 'is-unranked') + '"><td class="bnn-i-rank">' + (r.is_ranked ? r.rank + rankRange(r) : '–') + '</td>' +
            '<td><a href="' + countryUrl(r.country.slug) + '"><span class="bnn-i-flag">' + esc(r.country.flag_emoji) + '</span>' + esc(r.country.name) + '</a><small>' + esc(r.country.region) + '</small></td>' +
            '<td>' + (r.is_ranked ? '<strong>' + fmt(r.score, 1) + '</strong> ' + ci(r) + bar(r.score) + editorial(r) : '<em class="bnn-i-muted">' + esc(r.status_label) + '</em> ' + editorial(r)) + '</td>' +
            '<td>' + (r.is_ranked ? change(r.position_change) : '') + '</td><td>' + fmt(r.coverage * 100, 0) + '%</td></tr>';
        }).join('') || '<tr><td colspan="5" class="bnn-i-muted">No matching countries.</td></tr>';
      }
      root.querySelectorAll('th[data-k]').forEach(function (th) {
        th.tabIndex = 0;
        th.addEventListener('click', function () { if (sortKey === th.dataset.k) dir = -dir; else { sortKey = th.dataset.k; dir = 1; } draw(); });
      });
      q.addEventListener('input', draw); sel.addEventListener('change', draw); draw();
    }).catch(function () { fail(root); });
  }

  /* ---------- Official (source) rankings ---------- */
  function official(root) {
    api('official-rankings/', { indicator: root.dataset.indicator || 'wgi_cc' }).then(function (d) {
      if (!d.results.length) return fail(root, 'No published data for this index yet.');
      var src = d.results[0];
      root.innerHTML = '<div class="bnn-i-head"><div><span class="bnn-i-eyebrow">' + esc(src.source) + ' · ' + esc(refLabel(d.edition)) + '</span>' +
        '<p class="bnn-i-meta">' + esc(d.note) + '</p></div></div>' +
        '<div class="bnn-i-scroll"><table class="bnn-i-table"><thead><tr><th>Asia position<br><small>(BNN calculation)</small></th><th>Country</th><th>Value</th><th>Official global rank</th><th>Source</th></tr></thead><tbody>' +
        d.results.map(function (r) {
          return '<tr><td class="bnn-i-rank">' + r.bnn_asia_position + '</td><td><a href="' + countryUrl(r.country.slug) + '">' + esc(r.country.flag_emoji) + ' ' + esc(r.country.name) + '</a></td>' +
            '<td>' + fmt(r.value) + '</td><td>' + (r.official_global_rank ? r.official_global_rank + ' / ' + r.official_global_of : '–') + '</td>' +
            '<td><a href="' + esc(r.source_url) + '" target="_blank" rel="noopener">' + esc(r.source) + '</a></td></tr>';
        }).join('') + '</tbody></table></div>';
    }).catch(function () { fail(root); });
  }

  /* ---------- Country directory with tile map ---------- */
  function countries(root) {
    api('countries/').then(function (list) {
      var regions = {};
      list.forEach(function (c) { (regions[c.region] = regions[c.region] || []).push(c); });
      root.innerHTML = '<div class="bnn-i-tools wide"><input type="search" placeholder="Find a country…" aria-label="Find a country">' +
        '<div class="bnn-i-chips"><button class="on" data-r="">All</button>' + Object.keys(regions).sort().map(function (r) { return '<button data-r="' + esc(r) + '">' + esc(r) + '</button>'; }).join('') + '</div></div>' +
        '<div class="bnn-i-grid"></div>';
      var grid = root.querySelector('.bnn-i-grid'), q = root.querySelector('input'), reg = '';
      function draw() {
        var t = q.value.toLowerCase();
        grid.innerHTML = list.filter(function (c) { return (!reg || c.region === reg) && (!t || c.name.toLowerCase().indexOf(t) > -1); })
          .map(function (c) {
            return '<a class="bnn-i-tile" href="' + countryUrl(c.slug) + '"><span class="bnn-i-flag big">' + esc(c.flag_emoji) + '</span><strong>' + esc(c.name) + '</strong><small>' + esc(c.region) + '</small></a>';
          }).join('');
      }
      root.querySelectorAll('.bnn-i-chips button').forEach(function (b) {
        b.addEventListener('click', function () { root.querySelectorAll('.bnn-i-chips button').forEach(function (x) { x.classList.remove('on'); }); b.classList.add('on'); reg = b.dataset.r; draw(); });
      });
      q.addEventListener('input', draw); draw();
    }).catch(function () { fail(root); });
  }

  /* ---------- Country profile ---------- */
  function svgBars(items) {
    // horizontal 0–100 bars for normalised category scores
    var h = items.length * 34 + 10;
    return '<svg class="bnn-i-svg" viewBox="0 0 520 ' + h + '" role="img" aria-label="Category scores">' + items.map(function (it, i) {
      var y = i * 34 + 6, w = it.score == null ? 0 : it.score * 3.2;
      return '<text x="0" y="' + (y + 15) + '">' + esc(it.label) + '</text><rect x="190" y="' + y + '" width="320" height="20" rx="4" class="bg"/>' +
        (it.score == null ? '<text x="196" y="' + (y + 15) + '" class="na">Insufficient data</text>' :
          '<rect x="190" y="' + y + '" width="' + w + '" height="20" rx="4" class="fg"/><text x="' + (196 + Math.max(w, 20)) + '" y="' + (y + 15) + '" class="val">' + fmt(it.score, 1) + '</text>');
    }).join('') + '</svg>';
  }
  function country(root) {
    var slug = root.dataset.slug;
    if (!slug) return fail(root, 'No country selected.');
    api('countries/' + slug + '/profile/').then(function (d) {
      var c = d.country, overall = (d.scores || []).filter(function (s) { return !s.category; })[0];
      var byCat = {};
      d.observations.forEach(function (o) { (byCat[o.category] = byCat[o.category] || []).push(o); });
      var catScores = {};
      (d.scores || []).forEach(function (s) { if (s.category) catScores[s.category] = s; });
      var tabs = d.categories.map(function (cat, i) {
        return '<button role="tab" aria-selected="' + (i === 0) + '" data-t="' + esc(cat.slug) + '">' + esc(cat.name) + '</button>';
      }).join('');
      var panels = d.categories.map(function (cat, i) {
        var obs = byCat[cat.slug] || [];
        var current = obs.filter(function (o) { return !o.is_historical; }), hist = obs.filter(function (o) { return o.is_historical; });
        var cs = catScores[cat.slug];
        function row(o) {
          return '<tr><td>' + esc(o.indicator_name) + (o.sample_size ? '<small class="bnn-i-ci">' + fmt(o.sample_size, 0) + ' events analysed</small>' : '') + '</td><td><strong>' + fmt(o.value) + '</strong> ' + esc(o.unit) + (o.ci_low != null ? '<small class="bnn-i-ci">90%: ' + fmt(o.ci_low) + '–' + fmt(o.ci_high) + '</small>' : '') + '</td><td>' + esc(refLabel(o.reference_label)) +
            (o.data_status !== 'final' ? ' <span class="bnn-i-badge bnn-i-c-low">' + esc(o.data_status) + '</span>' : '') + '</td>' +
            '<td>' + (o.published_rank ? o.published_rank + ' / ' + o.published_rank_of : '–') + '</td>' +
            '<td><a href="' + esc(o.source_url) + '" target="_blank" rel="noopener">' + esc(o.source) + '</a></td></tr>';
        }
        return '<section role="tabpanel" data-p="' + esc(cat.slug) + '"' + (i ? ' hidden' : '') + '>' +
          '<p class="bnn-i-meta">' + esc(cat.description) + '</p>' +
          (cs ? '<p class="bnn-i-catscore">' + (cs.is_ranked ? 'Category score <strong>' + fmt(cs.score, 1) + '</strong> · Asia rank ' + cs.rank : esc(cs.status_label)) + '</p>' : '') +
          (current.length ? '<div class="bnn-i-scroll"><table class="bnn-i-table compact"><thead><tr><th>Indicator</th><th>Value</th><th>Reference</th><th>Global rank</th><th>Source</th></tr></thead><tbody>' + current.map(row).join('') + '</tbody></table></div>'
            : '<div class="bnn-i-empty">No verified data for this category in the current reporting period.</div>') +
          (hist.length ? '<details class="bnn-i-hist"><summary>Historical reference (' + hist.length + ') – not used in ' + esc(d.period.name) + ' scores</summary><table class="bnn-i-table compact"><tbody>' + hist.map(row).join('') + '</tbody></table></details>' : '') +
          '</section>';
      }).join('');
      var inc = d.recent_incidents || [];
      root.innerHTML =
        '<header class="bnn-i-hero"><div><span class="bnn-i-eyebrow">' + esc(c.region) + ' · Country intelligence ' + esc(d.period.name) + '</span>' +
        '<h1><span class="bnn-i-flag big">' + esc(c.flag_emoji) + '</span> ' + esc(c.name) + '</h1>' +
        '<p class="bnn-i-meta">Capital: ' + esc(c.capital) + ' · ' + freshness(d.last_updated) + '</p></div>' +
        '<div class="bnn-i-kpi">' + (overall && overall.is_ranked ?
          '<span>BNN Asia Index</span><b>' + fmt(overall.score, 1) + '</b><em>Asia rank ' + overall.rank + ' ' + change(overall.position_change) + '</em>' :
          '<span>BNN Asia Index</span><b class="na">Not ranked</b><em>' + esc(overall ? overall.status_label : 'Ranking not yet published') + '</em>') + '</div></header>' +
        (Object.keys(catScores).length ? '<div class="bnn-i-card">' + svgBars(d.categories.filter(function (x) { return catScores[x.slug]; }).map(function (x) { return { label: x.name, score: catScores[x.slug].score }; })) + '</div>' : '') +
        '<div class="bnn-i-tabs" role="tablist">' + tabs + '</div><div class="bnn-i-panels">' + panels + '</div>' +
        '<h2 class="bnn-i-h2">Verified incidents ' + esc(d.period.name) + '</h2>' +
        (Object.keys(d.incident_counts).length ? '<div class="bnn-i-counts">' + Object.keys(d.incident_counts).map(function (k) { return '<div><b>' + d.incident_counts[k] + '</b><span>' + esc(k) + '</span></div>'; }).join('') + '</div>' : '') +
        (inc.length ? '<ul class="bnn-i-inc">' + inc.map(function (i) {
          return '<li><time>' + esc(date(i.event_date)) + '</time><strong>' + esc(i.type) + '</strong> ' + esc(i.title) +
            '<div class="bnn-i-src">' + i.sources.map(function (s) { return '<a href="' + esc(s.url) + '" target="_blank" rel="noopener">' + esc(s.organisation) + '</a>'; }).join(' · ') + '</div></li>';
        }).join('') + '</ul>' : '<div class="bnn-i-empty">No published, verified incidents for this period yet.</div>') +
        (d.reports.length ? '<h2 class="bnn-i-h2">Reports</h2><ul class="bnn-i-reports">' + d.reports.map(reportLinks).join('') + '</ul>' : '') +
        '<p class="bnn-i-note">All figures link to their original source. BNN Asia scores are BNN Asia’s own calculation; official ranks belong to the publishing organisations.</p>';
      root.querySelectorAll('[role=tab]').forEach(function (b) {
        b.addEventListener('click', function () {
          root.querySelectorAll('[role=tab]').forEach(function (x) { x.setAttribute('aria-selected', x === b); });
          root.querySelectorAll('[role=tabpanel]').forEach(function (p) { p.hidden = p.dataset.p !== b.dataset.t; });
        });
      });
    }).catch(function () { fail(root, 'Country data is temporarily unavailable.'); });
  }

  /* ---------- Category page: indicator × country heat table ---------- */
  function category(root) {
    var slug = root.dataset.slug;
    Promise.all([api('config/'), api('indicators/')]).then(function (r) {
      var cat = r[0].categories.filter(function (c) { return c.slug === slug; })[0];
      if (!cat) return fail(root, 'This category is not currently published.');
      var inds = r[1].filter(function (i) { return i.category === slug; });
      root.innerHTML = '<div class="bnn-i-head"><div><span class="bnn-i-eyebrow">' + esc(cat.name) + '</span><p class="bnn-i-meta">' + esc(cat.description) + '</p></div>' +
        '<div class="bnn-i-tools"><select aria-label="Indicator">' + inds.map(function (i) { return '<option value="' + esc(i.code) + '">' + esc(i.name) + '</option>'; }).join('') + '</select></div></div><div class="bnn-i-out"></div>';
      var sel = root.querySelector('select'), out = root.querySelector('.bnn-i-out');
      function draw() {
        out.innerHTML = '<div class="bnn-i-skeleton"></div>';
        var o = document.createElement('div'); o.className = 'bnn-intel'; o.dataset.indicator = sel.value;
        out.innerHTML = ''; out.appendChild(o); official(o);
      }
      sel.addEventListener('change', draw); if (inds.length) draw(); else fail(out, 'No indicators published yet.');
    }).catch(function () { fail(root); });
  }

  /* ---------- Comparison ---------- */
  function compare(root) {
    Promise.all([api('countries/'), api('indicators/')]).then(function (r) {
      var cs = r[0], inds = r[1].filter(function (i) { return i.used_in_scoring; });
      var pre = (root.dataset.countries || 'bangladesh,india,pakistan').split(',');
      var chosenSet = pre.slice(0, 6);
      root.innerHTML = '<div class="bnn-i-tools wide"><input type="search" placeholder="Filter countries…" aria-label="Filter countries">' +
        '<div class="bnn-i-chips" role="group" aria-label="Countries to compare (up to 6)">' + cs.map(function (c) {
          return '<button type="button" data-s="' + esc(c.slug) + '" aria-pressed="' + (chosenSet.indexOf(c.slug) > -1) + '"' + (chosenSet.indexOf(c.slug) > -1 ? ' class="on"' : '') + '>' + esc(c.flag_emoji) + ' ' + esc(c.name) + '</button>'; }).join('') +
        '</div><small class="bnn-i-muted">Select up to 6 countries.</small></div><div class="bnn-i-out"></div>';
      var out = root.querySelector('.bnn-i-out'), filt = root.querySelector('input');
      filt.addEventListener('input', function () { var t = filt.value.toLowerCase(); root.querySelectorAll('.bnn-i-chips button').forEach(function (b) { b.hidden = t && b.textContent.toLowerCase().indexOf(t) < 0 && !b.classList.contains('on'); }); });
      root.querySelectorAll('.bnn-i-chips button').forEach(function (b) {
        b.addEventListener('click', function () {
          var i = chosenSet.indexOf(b.dataset.s);
          if (i > -1) chosenSet.splice(i, 1); else if (chosenSet.length < 6) chosenSet.push(b.dataset.s); else return;
          b.classList.toggle('on', chosenSet.indexOf(b.dataset.s) > -1); b.setAttribute('aria-pressed', chosenSet.indexOf(b.dataset.s) > -1); draw();
        });
      });
      function draw() {
        var chosen = chosenSet.slice();
        if (!chosen.length) { out.innerHTML = ''; return; }
        api('compare/', { countries: chosen.join(',') }).then(function (d) {
          var names = {}; cs.forEach(function (c) { names[c.slug] = c.flag_emoji + ' ' + c.name; });
          out.innerHTML = '<div class="bnn-i-scroll"><table class="bnn-i-table"><thead><tr><th>Indicator</th>' + chosen.map(function (s) { return '<th>' + esc(names[s]) + '</th>'; }).join('') + '</tr></thead><tbody>' +
            inds.filter(function (i) { return d.indicators[i.code]; }).map(function (i) {
              var vals = d.indicators[i.code].values, nums = chosen.map(function (s) { return vals[s] ? vals[s].value : null; }).filter(function (v) { return v != null; });
              var best = i.direction === 'lower_better' ? Math.min.apply(null, nums) : Math.max.apply(null, nums);
              return '<tr><td>' + esc(i.name) + ' <small>' + esc(i.unit) + '</small></td>' + chosen.map(function (s) {
                var v = vals[s];
                return '<td' + (v && v.value === best && nums.length > 1 ? ' class="best"' : '') + '>' + (v ? '<a href="' + esc(v.source_url) + '" target="_blank" rel="noopener" title="' + esc(refLabel(v.ref)) + '">' + fmt(v.value) + '</a>' : '<span class="bnn-i-muted">no data</span>') + '</td>';
              }).join('') + '</tr>';
            }).join('') + '</tbody></table></div><p class="bnn-i-note">Highlighted = best among selected countries. “no data” means no verified figure – it is not zero.</p>';
        }).catch(function () { fail(out); });
      }
      draw();
    }).catch(function () { fail(root); });
  }

  /* ---------- Incidents list ---------- */
  function incidents(root) {
    var p = { limit: root.dataset.limit || 20 };
    if (root.dataset.country) p.country__slug = root.dataset.country;
    api('incidents/', p).then(function (d) {
      var list = d.results || [];
      if (!list.length) return fail(root, 'No published, verified incidents yet.');
      root.innerHTML = '<ul class="bnn-i-inc">' + list.map(function (i) {
        return '<li><time>' + esc(date(i.event_date)) + '</time><strong>' + esc(i.type) + '</strong> <a href="' + countryUrl(i.country) + '">' + esc(i.title) + '</a>' +
          (i.victims_reported_min != null ? '<span class="bnn-i-muted"> · reported ' + (i.victims_reported_min === i.victims_reported_max ? i.victims_reported_min : i.victims_reported_min + '–' + i.victims_reported_max) + '</span>' : '') +
          '<div class="bnn-i-src">' + i.sources.map(function (s) { return '<a href="' + esc(s.url) + '" target="_blank" rel="noopener">' + esc(s.organisation) + '</a>'; }).join(' · ') + '</div></li>';
      }).join('') + '</ul>';
    }).catch(function () { fail(root); });
  }

  /* ---------- Methodology (live) ---------- */
  function methodology(root) {
    Promise.all([api('methodology/'), api('countries/').catch(function () { return []; })]).then(function (res) {
      var d = res[0], nCountries = (res[1] || []).length || 48;
      var m = d.methodology || {}, w = m.weights || [], vol = d.data_volume || {};
      var names = {}; w.forEach(function (x) { names[x.category] = x.name; });
      function catName(slug) { return names[slug] || String(slug || '').replace(/-/g, ' ').replace(/\b\w/g, function (c) { return c.toUpperCase(); }); }
      var survey = esc(CFG.surveyUrl || '/country-survey/');
      root.innerHTML =
        (CFG.preview ? '<div class="bnn-i-preview bnn-i-preview--slim"><span class="bnn-i-eyebrow">BNN Asia Index 2026 · In final review</span><p>' + esc(CFG.releaseNote || '') + '</p></div>' : '') +
        '<div class="bnn-i-counts">' +
        '<div><b>' + nCountries + '</b><span>Asian countries assessed</span></div>' +
        '<div><b>' + fmt(vol.events_in_countries, 0) + '</b><span>news events analysed (' + esc(d.period || '2026') + ')</span></div>' +
        '<div><b>' + fmt(vol.source_articles, 0) + '</b><span>source articles processed</span></div>' +
        '<div><b>' + fmt((d.indicators || []).length, 0) + '</b><span>indicators</span></div>' +
        '<div><b>' + fmt((w || []).length, 0) + '</b><span>assessment categories</span></div></div>' +

        '<h2 class="bnn-i-h2">Who produces the BNN Asia Index</h2><div class="bnn-i-card"><p>The BNN Asia Index is produced by BNN Asia’s research team together with our network of members, correspondents and country advisors across Asia. Researchers design the framework and run the analysis; country correspondents and advisors bring local knowledge and verify what happens on the ground; and BNN Asia’s editorial board reviews every country assessment before it is published.</p></div>' +

        '<h2 class="bnn-i-h2">Three sources of evidence</h2><div class="bnn-i-pillars">' +
        '<div class="bnn-i-card"><span class="bnn-i-eyebrow">01 · Human survey</span><h3>Country Assessment Survey</h3><p>A structured 40-question survey completed by BNN Asia members, journalists, correspondents and experts living and working in each country. It captures what people experience directly: pressure on the media, safety of journalists and activists, access to information, rule of law and governance.</p><p><a href="' + survey + '">Take part in the survey →</a></p></div>' +
        '<div class="bnn-i-card"><span class="bnn-i-eyebrow">02 · Big-data analysis</span><h3>Daily media monitoring</h3><p>Every day our data pipeline processes the global news-event record for ' + nCountries + ' Asian countries, using machine classification to identify events such as attacks on and arrests of journalists, protest repression and censorship. Counts are scaled to each country’s total news volume, so countries are compared fairly regardless of how much they are covered.</p></div>' +
        '<div class="bnn-i-card"><span class="bnn-i-eyebrow">03 · Verified records</span><h3>Incidents and official statistics</h3><p>Incidents documented and verified by BNN Asia, together with official statistics and international indices from organisations such as the World Bank and UNDP, provide the factual baseline for each country.</p></div>' +
        '</div>' +

        '<h2 class="bnn-i-h2">How the index is built</h2><div class="bnn-i-card"><p>For each country, survey results, media-monitoring signals and verified records are converted to comparable scores, normalised across Asia and combined within each category. Category scores are then weighted into the overall BNN Asia Index. Country teams and the editorial board review the combined results against what they know from the ground before any score is published.</p></div>' +

        '<h2 class="bnn-i-h2">Category weights</h2><div class="bnn-i-card">' + w.map(function (x) {
          return '<div class="bnn-i-wrow"><span>' + esc(x.name || x.category) + (x.ranked === false ? ' <em class="bnn-i-muted">(not scored this edition – weight shared across other categories)</em>' : '') + '</span>' + bar(x.weight) + '<b>' + fmt(x.weight, 0) + '%</b></div>';
        }).join('') + '</div>' +

        '<h2 class="bnn-i-h2">What we monitor</h2><div class="bnn-i-scroll"><table class="bnn-i-table compact"><thead><tr><th>Signal</th><th>Category</th><th>Targets</th><th>Perpetrators</th></tr></thead><tbody>' +
        (d.signals || []).filter(function (s) { return s.category_visible !== false; }).map(function (s) {
          return '<tr><td>' + esc(s.label) + '</td><td>' + esc(catName(s.category)) + '</td><td>' + esc((s.target_types || []).join(', ') || 'any') + '</td><td>' + esc((s.perpetrator_types || []).join(', ') || 'any') + '</td></tr>';
        }).join('') + '</tbody></table></div>' +

        '<h2 class="bnn-i-h2">Indicators</h2><div class="bnn-i-scroll"><table class="bnn-i-table compact"><thead><tr><th>Indicator</th><th>Category</th><th>Direction</th><th>Source</th></tr></thead><tbody>' +
        (d.indicators || []).map(function (i) {
          return '<tr><td>' + esc(i.name) + '</td><td>' + esc(catName(i.category)) + '</td><td>' + (i.direction === 'lower_better' ? 'lower is better' : 'higher is better') + '</td><td>' + esc(i.source) + '</td></tr>';
        }).join('') + '</tbody></table></div>' +

        '<h2 class="bnn-i-h2">Quality assurance</h2><div class="bnn-i-card"><ul class="bnn-i-qa">' +
        '<li><strong>Cross-checked evidence.</strong> Survey responses, media-monitoring signals and verified records are compared with each other; no single source decides a score.</li>' +
        '<li><strong>Local review.</strong> Correspondents and advisors in each country review their country’s results.</li>' +
        '<li><strong>Editorial sign-off.</strong> Every country assessment is approved by the BNN Asia editorial board before publication.</li>' +
        '<li><strong>No guessing.</strong> Missing data is never treated as zero; a country is ranked only when enough verified evidence is available.</li>' +
        '<li><strong>Independence.</strong> BNN Asia scores are BNN Asia’s own assessment; figures from other organisations are always credited to their source.</li>' +
        '</ul></div>' +

        '<div class="bnn-i-join"><div><span class="bnn-i-eyebrow">Get involved</span><h2>Help us assess your country</h2><p>Journalists, researchers, activists and BNN Asia members across Asia contribute to the Country Assessment Survey. Your experience helps build an accurate picture of press freedom and human rights in your country.</p></div>' +
        '<div class="bnn-i-join__cta"><a class="bnn-i-btn" href="' + survey + '">Join the country survey</a><a class="bnn-i-btn bnn-i-btn--line" href="' + esc(CFG.membershipUrl || '/membership/') + '">Become a member</a></div></div>' +

        (CFG.openData ? '<p class="bnn-i-note"><a class="bnn-i-dl" href="' + esc((CFG.apiPublic || '') + 'ranking.csv') + '">Download the full ranking (CSV)</a> · <a href="' + esc((CFG.apiPublic || '').replace(/v1\/?$/, '') + 'docs/') + '">API documentation</a></p>' : '');
    }).catch(function () { fail(root, 'Methodology details are temporarily unavailable.'); });
  }

  var VIEWS = { methodology: methodology, ranking: ranking, official: official, countries: countries, country: country, category: category, compare: compare, incidents: incidents };
  function boot() {
    document.querySelectorAll('.bnn-intel[data-bnn]').forEach(function (root) {
      var type = root.dataset.bnn, fn = VIEWS[type];
      if (!fn || root.dataset.ready) return;
      root.dataset.ready = 1;
      if (CFG.preview && type !== 'methodology' && type !== 'countries') return previewPanel(root, type);
      if (CFG.previewer && type !== 'methodology' && type !== 'countries') root.insertAdjacentHTML('beforebegin', previewBanner());
      fn(root);
    });
  }
  if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', boot); else boot();
})();
