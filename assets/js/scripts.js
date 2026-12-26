/* UserLog admin pages. Without JavaScript every form still works, only all fields are visible. */
document.addEventListener('DOMContentLoaded', () => {
    // a checkbox that ticks all others: data-ul-all="name of the others"
    document.querySelectorAll('[data-ul-all]').forEach((all) => {
        all.addEventListener('change', () => {
            all.form.querySelectorAll('[name="' + all.dataset.ulAll + '"]').forEach((box) => { box.checked = all.checked; });
        });
    });

    // parts that belong to one choice: data-ul-when="select name:value value"
    document.querySelectorAll('[data-ul-when]').forEach((part) => {
        const [name, values] = part.dataset.ulWhen.split(':');
        const source = part.closest('form').elements[name];
        const update = () => {
            const value = source.type === 'checkbox' ? (source.checked ? '1' : '0') : source.value;
            part.hidden = !values.split(' ').includes(value);
            part.querySelectorAll('[data-ul-required]').forEach((field) => { field.required = !part.hidden; });
        };
        source.addEventListener('change', update);
        update();
    });

    // presets of the setting form: data-ul-preset='["uid", ...]'
    document.querySelectorAll('[data-ul-preset]').forEach((button) => {
        const wanted = JSON.parse(button.dataset.ulPreset);
        button.addEventListener('click', () => {
            button.closest('fieldset').querySelectorAll('[name="option[]"]').forEach((box) => { box.checked = wanted.includes(box.value); });
        });
    });

    // forms that change several rows: ask for a row first, then for a confirmation
    document.querySelectorAll('form[data-ul-rows]').forEach((form) => {
        form.addEventListener('submit', (event) => {
            if (!form.querySelector('[name="' + form.dataset.ulRows + '"]:checked')) {
                event.preventDefault();
                window.alert(form.dataset.ulNone);
            } else if (form.elements.op.value === 'del' && !window.confirm(form.dataset.ulConfirm)) {
                event.preventDefault();
            }
        });
    });
});
