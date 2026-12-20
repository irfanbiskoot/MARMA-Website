(() => {
  const form = document.getElementById('joinForm');
  if (!form) return;
  const f = form.elements;
  const steps = document.querySelectorAll('.step');

  const rules = {
    phone: v => /^\+60\d{8,10}$/.test(v.replace(/[\s-]/g, '')) || 'Enter a valid phone number starting with +60.',
    full_name: v => v.trim().length > 0 || 'Enter your full name.',
    username: v => /^[A-Za-z0-9_.]{3,30}$/.test(v) || 'Username must be 3-30 letters, numbers, . or _',
    password: v => (/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[^A-Za-z0-9]).{12,20}$/.test(v)) ||
      'Use 12-20 characters with uppercase, lowercase, numbers and symbols.',
    ic: v => /^\d{6}-\d{2}-\d{4}$/.test(v) || 'Enter your IC number as 000000-00-0000.',
  };

  // Phone: keep the +60 prefix and digits only.
  f.phone.addEventListener('input', () => {
    let d = f.phone.value.replace(/\D/g, '');
    if (d.startsWith('60')) d = d.slice(2);
    f.phone.value = '+60' + d.slice(0, 10);
  });
  // IC: auto-insert dashes as 000000-00-0000.
  f.ic.addEventListener('input', () => {
    const d = f.ic.value.replace(/\D/g, '').slice(0, 12);
    f.ic.value = [d.slice(0, 6), d.slice(6, 8), d.slice(8)].filter(Boolean).join('-');
  });

  const check = name => {
    const el = f[name], ok = rules[name](el.value);
    el.setCustomValidity(ok === true ? '' : ok);
    el.setAttribute('aria-invalid', ok === true ? 'false' : 'true');
    return ok === true;
  };
  Object.keys(rules).forEach(n => f[n].addEventListener('blur', () => check(n)));
  Object.keys(rules).forEach(n => f[n].addEventListener('input', () => f[n].getAttribute('aria-invalid') === 'true' && check(n)));

  const setStep = n => steps.forEach(s => s.classList.toggle('is-active', Number(s.dataset.step) === n));

  form.addEventListener('submit', async e => {
    e.preventDefault();
    const bad = Object.keys(rules).filter(n => !check(n));
    if (bad.length) { f[bad[0]].reportValidity(); return; }

    const btn = form.querySelector('button[type=submit]');
    btn.disabled = true;
    try {
      const res = await fetch(form.action, { method: 'POST', body: new FormData(form) });
      const data = await res.json();
      if (!data.ok) { f.phone.setCustomValidity(''); alert(data.message); return; }
      setStep(data.next_step);
      // TODO: show the "Set up your profile" form once step 2 is designed.
    } catch {
      alert('Could not reach the server. Please try again.');
    } finally { btn.disabled = false; }
  });
})();
