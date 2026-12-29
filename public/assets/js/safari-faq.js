(() => {
  const root = document.querySelector('[data-faq]');
  if (!root) return;

  const input = root.querySelector('[data-faq-search]');
  const clear = root.querySelector('[data-faq-clear]');
  const status = root.querySelector('[data-faq-status]');
  const empty = root.querySelector('[data-faq-empty]');
  const links = [...root.querySelectorAll('[data-faq-category]')];
  const sections = [...root.querySelectorAll('[data-faq-section]')];
  let category = 'all';

  function update() {
    const words = input.value.toLowerCase().trim().split(/\s+/).filter(Boolean);
    let count = 0;
    sections.forEach(section => {
      let visible = 0;
      section.querySelectorAll('[data-faq-item]').forEach(item => {
        const matches = (category === 'all' || category === section.dataset.faqSection)
          && words.every(word => item.textContent.toLowerCase().includes(word));
        item.hidden = !matches;
        if (matches) visible++;
      });
      section.hidden = visible === 0;
      count += visible;
    });
    links.forEach(link => {
      if (link.dataset.faqCategory === category) link.setAttribute('aria-current', 'true');
      else link.removeAttribute('aria-current');
    });
    clear.hidden = !input.value;
    empty.hidden = count !== 0;
    status.hidden = !words.length && category === 'all';
    status.textContent = count + (count === 1 ? ' question found' : ' questions found');
  }

  links.forEach(link => link.addEventListener('click', event => {
    if (event.ctrlKey || event.metaKey || event.shiftKey || event.altKey) return;
    event.preventDefault();
    category = link.dataset.faqCategory;
    update();
  }));
  input.addEventListener('input', update);
  clear.addEventListener('click', () => {
    input.value = '';
    update();
    input.focus();
  });
  root.querySelector('[data-faq-search-wrap]').hidden = false;
  update();
})();
