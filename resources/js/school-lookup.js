(function(){
  const search = document.querySelector('#school_search');
  const list   = document.querySelector('#school_list');
  if (!search || !list) return;

  const baseUrl = search.dataset.url || '/api/school-lookup';

  let cache = {};  // label -> record
  let lastQ = '';

  async function fetchRows(q){
    try {
      const r = await fetch(`${baseUrl}?q=${encodeURIComponent(q)}`, {
        headers: { 'Accept': 'application/json' }
      });
      if (!r.ok) return [];
      return await r.json();
    } catch { return []; }
  }

  search.addEventListener('input', async (e) => {
    const q = e.target.value.trim();
    if (q.length < 3 || q === lastQ) return;
    lastQ = q;

    const rows = await fetchRows(q);
    cache = {};
    list.innerHTML = '';
    for (const it of rows) {
      const label = it.label ?? '';
      cache[label] = it;
      const opt = document.createElement('option');
      opt.value = label;
      list.appendChild(opt);
    }
  });

  function commit(){
    const sel = cache[search.value.trim()];
    if (!sel) return;

    const nameEl = document.querySelector('[name="source_school_name"]');
    const npsnEl = document.querySelector('[name="source_school_npsn"]');
    const refEl  = document.querySelector('[name="source_school_ref_id"]');

    if (nameEl) nameEl.value = (sel.label || '').split('•')[0].trim();
    if (npsnEl) npsnEl.value = sel.npsn || '';
    if (refEl)  refEl.value  = String(sel.id);
  }

  search.addEventListener('change', commit);
  search.addEventListener('blur', commit);
  search.addEventListener('keydown', (e)=>{ if (e.key === 'Enter') commit(); });
})();