function prepareForm(k) {
  const f = $('form'),
    inputs = all('input,select', root);
  for (const n of inputs) n.required = n.id !== 'ehRegEmail' && n.id !== 'trustedTerminalCheck';
  for (const n of inputs) if (k !== '01' && n.placeholder?.includes('@agrisphere.org')) n.placeholder = 'username@gmail.com';
  for (const b of all('form button[type=button]:not(#policyToggleBtn)'))
    click(b, () => {
      const n = $('input', b.parentElement);
      if (n) {
        n.type = n.type === 'password' ? 'text' : 'password';
        if (k === '01') b.setAttribute('aria-label', n.type === 'password' ? 'Show password' : 'Hide password');
        b.querySelector('span').textContent = n.type === 'password' ? 'visibility' : 'visibility_off';
      }
    });
  return { f, inputs };
}
