(function () {
    var SELECTOR = '.positive-input, .qty-input';

    function parseNum(v) {
        if (v === '' || v === null || v === undefined) return null;
        var n = Number(v);
        return Number.isFinite(n) ? n : null;
    }

    function getMin(input) {
        var m = parseFloat(input.getAttribute('min'));
        return Number.isFinite(m) && m > 0 ? m : 1;
    }

    function getLabel(input) {
        if (input.dataset.label) return input.dataset.label;
        var col = input.closest('[class*="col-"], td');
        if (col) {
            var lbl = col.querySelector('.form-label');
            if (lbl) return lbl.textContent.replace(/\(min\.\s*\d+\)/gi, '').trim();
        }
        return 'Nilai';
    }

    function getWrap(input) {
        return input.closest('.positive-field, .qty-field') || input.parentElement;
    }

    function clearErr(input) {
        input.classList.remove('is-invalid');
        var w = getWrap(input);
        w.querySelectorAll('.positive-error').forEach(function (e) { e.remove(); });
    }

    function showErr(input) {
        clearErr(input);
        var val = parseNum(input.value);
        var min = getMin(input);
        var label = getLabel(input);
        var msg = val === 0
            ? label + ' tidak boleh 0. Silakan isi ulang, minimum ' + min + '.'
            : label + ' wajib diisi minimal ' + min + '. Nilai 0 tidak diperbolehkan.';
        var div = document.createElement('div');
        div.className = 'invalid-feedback positive-error d-block';
        div.textContent = msg;
        input.classList.add('is-invalid');
        getWrap(input).appendChild(div);
    }

    function isInvalid(input) {
        var val = parseNum(input.value);
        var min = getMin(input);
        return val === null || val < min;
    }

    function clearAlert(form) {
        var a = form.querySelector('.positive-input-alert');
        if (a) a.remove();
    }

    function showAlert(form) {
        clearAlert(form);
        var a = document.createElement('div');
        a.className = 'alert alert-danger positive-input-alert mb-3';
        a.innerHTML = '<i class="bi bi-exclamation-triangle me-2"></i>Terdapat input bernilai <strong>0</strong> atau kosong. Silakan isi ulang dengan nilai minimal <strong>1</strong>.';
        form.insertBefore(a, form.firstChild);
    }

    window.magerValidateForm = function (form) {
        if (!form) return false;
        var inputs = form.querySelectorAll(SELECTOR);
        var firstBad = null;
        inputs.forEach(function (input) {
            if (isInvalid(input)) {
                showErr(input);
                if (!firstBad) firstBad = input;
            } else {
                clearErr(input);
            }
        });
        if (firstBad) {
            clearAlert(form);
            showAlert(form);
            firstBad.focus();
            firstBad.scrollIntoView({ behavior: 'smooth', block: 'center' });
            return false;
        }
        clearAlert(form);
        return true;
    };

    document.addEventListener('input', function (e) {
        if (!e.target.matches(SELECTOR)) return;
        if (isInvalid(e.target)) showErr(e.target);
        else clearErr(e.target);
    }, true);

    document.addEventListener('blur', function (e) {
        if (!e.target.matches(SELECTOR)) return;
        if (isInvalid(e.target)) showErr(e.target);
    }, true);

    document.addEventListener('submit', function (e) {
        var form = e.target;
        if (!(form instanceof HTMLFormElement)) return;
        if (!form.querySelector(SELECTOR)) return;
        if (!window.magerValidateForm(form)) {
            e.preventDefault();
            e.stopImmediatePropagation();
        }
    }, true);
})();
