'use strict';
document.querySelectorAll('form[data-confirm]').forEach((form) => {
    form.addEventListener('submit', (event) => {
        if (!window.confirm(form.dataset.confirm)) event.preventDefault();
    });
});
const from = document.querySelector('#from');
const to = document.querySelector('#to');
function validateRange() {
    to.setCustomValidity(from.value && to.value && from.value > to.value
        ? 'Ngày kết thúc phải bằng hoặc sau ngày bắt đầu.' : '');
}
from.addEventListener('change', validateRange);
to.addEventListener('change', validateRange);
validateRange();
