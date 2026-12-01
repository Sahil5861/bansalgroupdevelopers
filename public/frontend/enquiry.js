(function() {
    var form = document.getElementById('enquiryForm');
    if (!form) return;

    var alertBox = document.getElementById('enquiryAlert');
    var submitBtn = document.getElementById('enquirySubmit');
    var spinner = submitBtn.querySelector('.spinner-border');
    var modalEl = document.getElementById('enquiryModal');

    function clearErrors() {
        alertBox.className = 'enquiry-alert';
        alertBox.textContent = '';
        form.querySelectorAll('.is-invalid').forEach(function(el) {
            el.classList.remove('is-invalid');
        });
        form.querySelectorAll('.invalid-feedback').forEach(function(el) {
            el.textContent = '';
        });
    }

    function showAlert(type, msg) {
        alertBox.className = 'enquiry-alert ' + type;
        alertBox.textContent = msg;
    }

    function setLoading(state) {
        submitBtn.disabled = state;
        spinner.classList.toggle('d-none', !state);
    }

    form.addEventListener('submit', function(e) {
        e.preventDefault();
        clearErrors();
        setLoading(true);

        fetch(form.action, {
                method: 'POST',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': form.querySelector('input[name="_token"]').value
                },
                body: new FormData(form)
            })
            .then(function(res) {
                return res.json().then(function(data) {
                    return {
                        status: res.status,
                        data: data
                    };
                });
            })
            .then(function(r) {
                if (r.status === 422) {
                    var errors = r.data.errors || {};
                    Object.keys(errors).forEach(function(field) {
                        var input = form.querySelector('[name="' + field + '"]');
                        if (input) {
                            input.classList.add('is-invalid');
                            var fb = input.parentElement.querySelector('.invalid-feedback');
                            if (fb) fb.textContent = errors[field][0];
                        }
                    });
                    showAlert('error', 'Please correct the highlighted fields.');
                } else if (r.status === 429) {
                    showAlert('error', 'Too many attempts. Please try again in a minute.');
                } else if (r.status >= 200 && r.status < 300 && r.data.success) {
                    form.reset();
                    showAlert('success', r.data.message ||
                        'Thank you! Your enquiry has been submitted.');
                    setTimeout(function() {
                        var modal = bootstrap.Modal.getInstance(modalEl);
                        if (modal) modal.hide();
                        clearErrors();
                    }, 2500);
                } else {
                    showAlert('error', (r.data && r.data.message) ||
                        'Something went wrong. Please try again.');
                }
            })
            .catch(function() {
                showAlert('error', 'Network error. Please check your connection and try again.');
            })
            .finally(function() {
                setLoading(false);
            });
    });

    modalEl.addEventListener('hidden.bs.modal', function() {
        clearErrors();
    });
})();