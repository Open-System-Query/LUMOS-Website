/* LUMOS Website Interactions: Apps Filter & In-Page Sub-Tabs */
(function () {
  document.addEventListener('DOMContentLoaded', () => {
    const hashTabs = Array.from(document.querySelectorAll('.sub-tabs a[href^="#"]'));
    if (hashTabs.length) {
      function syncActiveTab(hash) {
        if (!hash) return;
        const match = hashTabs.find(a => a.getAttribute('href') === hash);
        if (!match) return;
        hashTabs.forEach(a => a.classList.remove('active'));
        match.classList.add('active');
      }
      hashTabs.forEach(tab => {
        tab.addEventListener('click', () => syncActiveTab(tab.getAttribute('href')));
      });
      if (window.location.hash) syncActiveTab(window.location.hash);
      window.addEventListener('hashchange', () => syncActiveTab(window.location.hash));
    }

    const search = document.getElementById('app-search');
    const cat    = document.getElementById('app-category');
    const cards  = Array.from(document.querySelectorAll('[data-app-card]'));
    if (!search || !cards.length) return;

    function applyFilter() {
      const q = search.value.trim().toLowerCase();
      const c = cat ? cat.value : 'all';
      cards.forEach(card => {
        const txt = (card.getAttribute('data-search') || '').toLowerCase();
        const cardCat = card.getAttribute('data-cat') || '';
        const show = (!q || txt.includes(q)) && (c === 'all' || cardCat === c);
        card.style.display = show ? '' : 'none';
      });
    }

    search.addEventListener('input', applyFilter);
    cat?.addEventListener('change', applyFilter);
  });
})();
