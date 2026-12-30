document.addEventListener('DOMContentLoaded', () => {
  initCasesAjaxFilter();
  initProjectCalculator();
  initBriefForm();
});

/**
 * Calls native 1C-Bitrix D7 Component AJAX Controller:
 * /bitrix/services/main/ajax.php?c=velorah:cases.list&action=filter&mode=class
 */
function initCasesAjaxFilter() {
  const bar = document.getElementById('casesFilterBar');
  const grid = document.getElementById('casesGrid');
  const yearSelect = document.getElementById('casesYearFilter');
  const countEl = document.getElementById('casesCount');
  if (!bar || !grid) return;

  const lang = bar.getAttribute('data-lang') || 'ru';
  let activeCategory = bar.querySelector('.vl-chip.is-active')?.getAttribute('data-category') || 'all';

  async function runFilter() {
    const year = yearSelect ? yearSelect.value : 'all';
    const params = new URLSearchParams({
      c: 'velorah:cases.list',
      action: 'filter',
      mode: 'class',
      category: activeCategory,
      year,
      lang,
    });

    const urlParams = new URLSearchParams();
    if (activeCategory !== 'all') urlParams.set('category', activeCategory);
    if (year !== 'all') urlParams.set('year', year);
    window.history.replaceState({}, '', window.location.pathname + (urlParams.toString() ? `?${urlParams.toString()}` : ''));

    try {
      const res = await fetch(`/bitrix/services/main/ajax.php?${params.toString()}`, {
        headers: { Accept: 'application/json' },
      });
      const json = await res.json();
      const data = json.data || json;
      if (data && data.ok) {
        grid.innerHTML = data.html;
        if (countEl) countEl.textContent = String(data.count);
        const labelEl = document.getElementById('casesCountLabel');
        if (labelEl) {
          const n = Number(data.count) || 0;
          if (lang === 'en') {
            labelEl.textContent = n === 1 ? 'project' : 'projects';
          } else {
            const m10 = n % 10, m100 = n % 100;
            const pluralRuProjects = (m10 === 1 && m100 !== 11) ? 'проект' : (m10 >= 2 && m10 <= 4 && (m100 < 12 || m100 > 14)) ? 'проекта' : 'проектов';
            labelEl.textContent = pluralRuProjects;
          }
        }
      }
    } catch (err) {
      console.warn('Bitrix AJAX filter fallback', err);
    }
  }

  bar.querySelectorAll('.vl-chip[data-category]').forEach((btn) => {
    btn.addEventListener('click', () => {
      bar.querySelectorAll('.vl-chip[data-category]').forEach((b) => b.classList.remove('is-active'));
      btn.classList.add('is-active');
      activeCategory = btn.getAttribute('data-category') || 'all';
      runFilter();
    });
  });

  if (yearSelect) {
    yearSelect.addEventListener('change', runFilter);
  }
}

/**
 * Interactive Project Budget Configurator on /pricing/
 * Calls velorah:brief.form calculateAction (with instant optimistic update).
 */
function initProjectCalculator() {
  const calc = document.getElementById('velorahCalculator');
  if (!calc) return;

  const lang = calc.getAttribute('data-lang') || 'ru';
  const totalEl = document.getElementById('calcTotal');
  const weeksEl = document.getElementById('calcWeeks');
  const transferLink = document.getElementById('calcToBriefLink');
  const baseRadios = calc.querySelectorAll('input[name="calc_package"]');
  const addonBoxes = calc.querySelectorAll('input[name="calc_addon"]');

  const basePrices = {
    sprint: { price: 4800, weeks: 2, label: 'Creative Sprint' },
    flagship: { price: 12500, weeks: 6, label: 'Flagship Production' },
    retainer: { price: 8400, weeks: 4, label: 'Dedicated Retainer' },
  };

  function recalculate() {
    const pkgKey = calc.querySelector('input[name="calc_package"]:checked')?.value || 'flagship';
    const base = basePrices[pkgKey] || basePrices.flagship;
    let total = base.price;
    let weeks = base.weeks;
    const selectedAddons = [];

    addonBoxes.forEach((box) => {
      if (box.checked) {
        total += Number(box.getAttribute('data-price') || 0);
        weeks += Number(box.getAttribute('data-weeks') || 0);
        selectedAddons.push(box.value);
      }
    });

    if (totalEl) totalEl.textContent = `$${total.toLocaleString('en-US')}`;
    if (weeksEl) {
      weeksEl.textContent = lang === 'en' ? `~${weeks} weeks estimated delivery` : `~${weeks} нед. ориентировочный срок`;
    }
    if (transferLink) {
      const prefix = lang === 'en' ? '/en' : '';
      const qs = new URLSearchParams({
        package: base.label,
        budget: String(total),
        addons: selectedAddons.join(','),
      });
      transferLink.setAttribute('href', `${prefix}/contact/?${qs.toString()}`);
    }
  }

  baseRadios.forEach((r) => r.addEventListener('change', recalculate));
  addonBoxes.forEach((b) => b.addEventListener('change', recalculate));
  recalculate();
}

/**
 * Brief Form submission via Bitrix D7 AJAX Controller (velorah:brief.form -> submitAction)
 * with bitrix_sessid CSRF verification + URL query prefill from /pricing/ calculator.
 */
function initBriefForm() {
  const form = document.getElementById('velorahBriefForm');
  if (!form) return;

  const lang = form.getAttribute('data-lang') || 'ru';
  const sessid = form.getAttribute('data-sessid') || '';
  const feedback = document.getElementById('briefFeedback');

  // Auto-prefill from URL parameters (?package=...&budget=...&addons=...&service=...)
  const qs = new URLSearchParams(window.location.search);
  const pkgParam = qs.get('package');
  const budgetParam = qs.get('budget');
  const addonsParam = qs.get('addons');
  const serviceParam = qs.get('service');

  if (pkgParam) {
    const sel = form.querySelector('#briefPackage');
    if (sel) sel.value = pkgParam;
  }
  if (budgetParam) {
    const bud = form.querySelector('#briefBudget');
    if (bud) bud.value = budgetParam;
  }
  if (addonsParam) {
    const opt = form.querySelector('#briefOptionsInput');
    if (opt) opt.value = addonsParam;
  }
  if (serviceParam || addonsParam) {
    const msg = form.querySelector('#briefMessage');
    if (msg && !msg.value) {
      const parts = [];
      if (serviceParam) parts.push(lang === 'en' ? `Service: ${serviceParam}` : `Услуга: ${serviceParam}`);
      if (addonsParam) parts.push(lang === 'en' ? `Selected modules: ${addonsParam}` : `Выбранные модули: ${addonsParam}`);
      msg.value = parts.join('\n') + '\n';
    }
  }

  form.addEventListener('submit', async (e) => {
    e.preventDefault();
    const btn = form.querySelector('button[type="submit"]');
    if (btn) btn.disabled = true;

    const fd = new FormData(form);
    fd.set('lang', lang);
    fd.set('sessid', sessid);

    try {
      const res = await fetch('/bitrix/services/main/ajax.php?c=velorah:brief.form&action=submit&mode=class', {
        method: 'POST',
        headers: { 'X-Bitrix-Csrf-Token': sessid },
        body: fd,
      });
      const json = await res.json();
      const data = json.data || json;

      if (data && data.ok) {
        if (feedback) {
          feedback.className = 'vl-feedback is-success';
          feedback.textContent = data.message;
        }
        form.reset();
      } else if (feedback) {
        feedback.className = 'vl-feedback is-error';
        feedback.textContent = (data && data.error) || (json.errors && json.errors[0]?.message) || 'Validation error';
      }
    } catch {
      if (feedback) {
        feedback.className = 'vl-feedback is-error';
        feedback.textContent = lang === 'en' ? 'Network error. Please try again.' : 'Ошибка сети. Попробуйте снова.';
      }
    } finally {
      if (btn) btn.disabled = false;
    }
  });
}
