'use strict';
const from = document.querySelector('#from');
const to = document.querySelector('#to');
function validateRange() {
    to.setCustomValidity(from.value && to.value && from.value > to.value
        ? 'Ngày kết thúc phải bằng hoặc sau ngày bắt đầu.' : '');
}
from.addEventListener('change', validateRange);
to.addEventListener('change', validateRange);
validateRange();

// Giữ ô nhập gốc để trình duyệt kiểm tra và gửi dữ liệu như trước.
if (typeof HTMLDialogElement !== 'undefined' && HTMLDialogElement.prototype.showModal) {
    document.querySelectorAll('input[type="date"], input[type="month"]').forEach(addCalendar);
}

function addCalendar(input) {
    const wrapper = document.createElement('div');
    wrapper.className = 'date-field';
    input.before(wrapper);
    const trigger = document.createElement('button');
    trigger.type = 'button';
    trigger.className = 'calendar-trigger';
    trigger.setAttribute('aria-haspopup', 'dialog');
    trigger.setAttribute('aria-label', 'Mở lịch ' + input.labels[0].textContent.trim());
    trigger.innerHTML = '<svg aria-hidden="true" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"><rect x="3" y="5" width="18" height="16" rx="3"/><path d="M7 3v4m10-4v4M3 11h18M8 15h2m4 0h2"/></svg>';
    wrapper.append(input, trigger);
    trigger.addEventListener('click', () => openCalendar(input, wrapper));
}

function openCalendar(input, wrapper) {
    const monthsOnly = input.getAttribute('type') === 'month';
    const today = new Intl.DateTimeFormat('sv-SE', {
        timeZone: 'Asia/Ho_Chi_Minh', year: 'numeric', month: '2-digit', day: '2-digit'
    }).format(new Date());
    const current = monthsOnly ? today.slice(0, 7) : today;
    const initial = input.value || today;
    let year = Number(initial.slice(0, 4));
    let month = Number(initial.slice(5, 7));
    const pad = n => String(n).padStart(2, '0');
    const dialog = document.createElement('dialog');
    dialog.className = 'calendar';
    dialog.setAttribute('aria-label', monthsOnly ? 'Chọn tháng' : 'Chọn ngày');
    dialog.innerHTML = '<header></header><div class="calendar-grid"></div><div class="calendar-actions"></div>';
    const [header, grid, actions] = dialog.children;
    document.body.append(dialog);

    function button(parent, label, action) {
        const el = document.createElement('button');
        el.type = 'button';
        el.textContent = label;
        el.onclick = action;
        parent.append(el);
        return el;
    }

    function choose(value) {
        input.value = value;
        input.dispatchEvent(new Event('input', { bubbles: true }));
        input.dispatchEvent(new Event('change', { bubbles: true }));
        dialog.close();
    }

    function move(step) {
        if (monthsOnly) year += step;
        else {
            const next = new Date(year, month - 1 + step, 1);
            year = next.getFullYear();
            month = next.getMonth() + 1;
        }
        render();
    }

    const prev = button(header, '‹', () => move(-1));
    prev.setAttribute('aria-label', monthsOnly ? 'Năm trước' : 'Tháng trước');
    const monthSelect = document.createElement('select');
    if (!monthsOnly) {
        monthSelect.setAttribute('aria-label', 'Tháng');
        for (let i = 1; i <= 12; i++) monthSelect.add(new Option('Tháng ' + i, i));
        monthSelect.onchange = () => { month = Number(monthSelect.value); render(); };
        header.append(monthSelect);
    }
    const yearInput = document.createElement('input');
    yearInput.type = 'number';
    yearInput.min = '1000';
    yearInput.max = '9999';
    yearInput.setAttribute('aria-label', 'Năm');
    yearInput.onchange = () => {
        if (yearInput.value && yearInput.validity.valid) year = Number(yearInput.value);
        render();
    };
    header.append(yearInput);
    const next = button(header, '›', () => move(1));
    next.setAttribute('aria-label', monthsOnly ? 'Năm sau' : 'Tháng sau');
    button(actions, monthsOnly ? 'Tháng này' : 'Hôm nay', () => choose(current));
    if (!input.required) button(actions, 'Bỏ chọn', () => choose(''));
    button(actions, 'Đóng', () => dialog.close());

    function position() {
        const box = wrapper.getBoundingClientRect();
        const top = box.bottom + 5;
        const height = dialog.offsetHeight;
        const above = box.top - height - 5;
        dialog.style.left = Math.max(10, Math.min(box.left, innerWidth - dialog.offsetWidth - 10)) + 'px';
        dialog.style.top = Math.max(10, top + height <= innerHeight - 10 ? top :
            (above >= 10 ? above : innerHeight - height - 10)) + 'px';
    }

    function render() {
        yearInput.value = year;
        monthSelect.value = month;
        prev.disabled = year === 1000 && (monthsOnly || month === 1);
        next.disabled = year === 9999 && (monthsOnly || month === 12);
        grid.replaceChildren();
        grid.classList.toggle('months', monthsOnly);
        if (!monthsOnly) {
            for (const name of ['T2','T3','T4','T5','T6','T7','CN']) {
                const day = document.createElement('span');
                day.textContent = name;
                grid.append(day);
            }
        }
        const count = monthsOnly ? 12 : new Date(year, month, 0).getDate();
        for (let i = 1; i <= count; i++) {
            const value = year + '-' + (monthsOnly ? pad(i) : pad(month) + '-' + pad(i));
            const item = button(grid, monthsOnly ? 'Tháng ' + i : i, () => choose(value));
            if (!monthsOnly && i === 1) {
                item.style.gridColumnStart = (new Date(year, month - 1, 1).getDay() + 6) % 7 + 1;
            }
            item.setAttribute('aria-label', value.split('-').reverse().join('/'));
            item.setAttribute('aria-pressed', String(value === input.value));
            if (value === current) item.setAttribute('aria-current', 'date');
        }
        position();
    }

    dialog.onclick = event => {
        const rect = dialog.getBoundingClientRect();
        if (event.target === dialog && (event.clientX < rect.left || event.clientX > rect.right ||
            event.clientY < rect.top || event.clientY > rect.bottom)) dialog.close();
    };
    dialog.onclose = () => {
        window.removeEventListener('resize', position);
        dialog.remove();
    };
    window.addEventListener('resize', position);
    render();
    dialog.showModal();
    position();
}

// Giữ lựa chọn từ PHP khi mở giao dịch cũ hoặc tải lại bộ lọc.
function filterCategories(select, type, keepSelected) {
    const options = Array.from(select.options);

    for (const option of options) {
        const group = option.dataset.type;
        const mismatch = type && group && group !== type;
        option.hidden = Boolean(mismatch && !(keepSelected && option.selected));
        option.disabled = option.hidden;
    }
    if (select.selectedOptions[0]?.disabled) select.value = '';
}

const entryCategory = document.querySelector('#category');
const typeRadios = document.querySelectorAll('.type-options input');
const filterType = document.querySelector('#filter-type');
const filterCategory = document.querySelector('#filter-category');
function syncCategories() {
    const checked = document.querySelector('.type-options input:checked');
    filterCategories(entryCategory, checked ? checked.value : '', true);
    filterCategories(filterCategory, filterType.value, true);
}
typeRadios.forEach(radio => {
    radio.addEventListener('change', () => filterCategories(entryCategory, radio.value, false));
});
filterType.addEventListener('change', () => filterCategories(filterCategory, filterType.value, false));
window.addEventListener('pageshow', syncCategories);
syncCategories();

// Bổ sung hộp thoại trên trình duyệt hỗ trợ, giữ form PHP khi tắt JavaScript.
const entry = document.querySelector('.entry-form');
const amount = entry.elements.amount;
function validateAmount() {
    const valid = /^\d{1,13}(\.\d{1,2})?$/.test(amount.value) && /[1-9]/.test(amount.value);
    amount.setCustomValidity(amount.value && !valid
        ? 'Nhập số dương, tối đa 13 chữ số nguyên và 2 chữ số lẻ, ví dụ 12500.50.' : '');
}
amount.addEventListener('input', validateAmount);
validateAmount();

if (typeof HTMLDialogElement !== 'undefined' && HTMLDialogElement.prototype.showModal) {
    setupDialogs();
} else {
    document.querySelectorAll('form[data-confirm]').forEach(form => {
        form.onsubmit = () => window.confirm(form.dataset.confirm);
    });
}

function setupDialogs() {
    const panel = document.querySelector('.entry-panel');
    const editor = document.querySelector('#editor');
    const remove = document.querySelector('#remove-dialog');
    const add = document.querySelector('[href="#transaction-form"]');
    const opener = document.querySelector('.row-actions a[href*="edit=' + entry.elements.id.value + '#"]') || add;
    editor.append(panel);
    add.setAttribute('aria-haspopup', 'dialog');

    for (const dialog of [editor, remove]) {
        dialog.querySelectorAll('[data-close]').forEach(button => {
            button.onclick = () => dialog.close();
        });
        dialog.addEventListener('click', event => {
            if (event.target !== dialog) return;
            const rect = dialog.getBoundingClientRect();
            if (event.clientX >= rect.left && event.clientX <= rect.right &&
                event.clientY >= rect.top && event.clientY <= rect.bottom) return;
            if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;
            dialog.animate([
                { transform: 'translateX(0)' }, { transform: 'translateX(-4px)' },
                { transform: 'translateX(3px)' }, { transform: 'translateX(0)' }
            ], { duration: 190, easing: 'ease-out' });
        });
    }

    // PHP nạp dữ liệu sửa qua GET và khôi phục dữ liệu bị từ chối qua session.
    if (panel.dataset.open === '1') {
        if (panel.dataset.failed === '1') {
            const errors = document.querySelector('.notice.error');
            if (errors) entry.prepend(errors);
        }
        editor.showModal();
        editor.addEventListener('close', () => {
            history.replaceState(null, '', panel.dataset.home);
            opener.focus();
        }, { once: true });
    }

    add.addEventListener('click', event => {
        event.preventDefault();
        // Reset cả trạng thái :user-invalid trước khi điền giá trị mặc định cho lần thêm mới.
        entry.reset();
        entry.querySelector('.notice.error')?.remove();
        entry.elements.action.value = 'create';
        entry.elements.id.value = '';
        entry.elements.type.value = 'expense';
        entry.elements.date.value = panel.dataset.today;
        entry.elements.category.value = '';
        amount.value = '';
        entry.elements.description.value = '';
        validateAmount();
        filterCategories(entryCategory, 'expense', false);
        editor.querySelector('#form-title').textContent = 'Thêm giao dịch';
        entry.querySelector('[type="submit"]').textContent = 'Lưu giao dịch';
        editor.showModal();
    });

    document.querySelectorAll('form[data-confirm]').forEach(form => {
        form.addEventListener('submit', event => {
            event.preventDefault();
            const row = form.closest('tr');
            remove.querySelector('strong').textContent = row.querySelector('strong').textContent.trim();
            remove.querySelector('time').textContent = row.cells[1].textContent.trim();
            remove.querySelector('.remove-amount').textContent = row.querySelector('.amount').textContent.trim();
            remove.querySelector('.danger').onclick = () => {
                remove.close();
                form.submit();
            };
            remove.showModal();
        });
    });
}
