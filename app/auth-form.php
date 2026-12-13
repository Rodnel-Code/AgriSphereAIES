// Only account screens use the dotted background.
function setupAccountGrid(stage) {
  stage.classList.add('auth-grid');
  const motion = matchMedia('(hover: hover) and (pointer: fine) and (prefers-reduced-motion: no-preference)');
  const clear = () => stage.classList.remove('grid-hover');
  stage.onpointermove = (event) => {
    if (!motion.matches || event.pointerType !== 'mouse' || event.target !== stage) return clear();
    stage.style.setProperty('--dot-x', event.offsetX + 'px');
    stage.style.setProperty('--dot-y', event.offsetY + 'px');
    stage.classList.add('grid-hover');
  };
  stage.onpointerleave = clear;
}

function prepareForm(k) {
  setupAccountGrid($('main', root));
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
