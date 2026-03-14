/**
 * ProBusiness Theme — Contact Form Handler
 * Handles AJAX submission, validation, and UX feedback.
 */

(function () {
    'use strict';

    const form    = document.getElementById('probusiness-contact-form');
    const msgBox  = document.getElementById('contact-form-message');
    const submitBtn = form ? form.querySelector('#contact-submit-btn') : null;

    if (!form || !submitBtn || typeof ProBusinessData === 'undefined') {
        return;
    }

    /* ============================================
       CLIENT-SIDE VALIDATION
       ============================================ */
    const validators = {
        contact_name: (val) => val.length >= 2 ? '' : 'Please enter your full name (at least 2 characters).',
        contact_email: (val) => /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(val) ? '' : 'Please enter a valid email address.',
        contact_subject: (val) => val.length >= 3 ? '' : 'Please enter a subject.',
        contact_message: (val) => val.length >= 10 ? '' : 'Please enter a message (at least 10 characters).',
    };

    const showFieldError = (field, message) => {
        clearFieldError(field);
        field.style.borderColor = '#ef4444';
        const err = document.createElement('span');
        err.className = 'field-error';
        err.style.cssText = 'color:#ef4444;font-size:12px;display:block;margin-top:4px;';
        err.textContent = message;
        field.parentNode.appendChild(err);
    };

    const clearFieldError = (field) => {
        field.style.borderColor = '';
        const existing = field.parentNode.querySelector('.field-error');
        if (existing) existing.remove();
    };

    const validateForm = () => {
        let valid = true;
        Object.entries(validators).forEach(([name, fn]) => {
            const field = form.querySelector(`[name="${name}"]`);
            if (!field) return;
            const error = fn(field.value.trim());
            if (error) {
                showFieldError(field, error);
                valid = false;
            } else {
                clearFieldError(field);
            }
        });
        return valid;
    };

    // Real-time validation on blur
    Object.keys(validators).forEach((name) => {
        const field = form.querySelector(`[name="${name}"]`);
        if (!field) return;
        field.addEventListener('blur', () => {
            const error = validators[name](field.value.trim());
            if (error) showFieldError(field, error);
            else clearFieldError(field);
        });
        field.addEventListener('input', () => {
            if (field.style.borderColor === 'rgb(239, 68, 68)') {
                const error = validators[name](field.value.trim());
                if (!error) clearFieldError(field);
            }
        });
    });


    /* ============================================
       SHOW MESSAGE
       ============================================ */
    const showMessage = (message, type) => {
        if (!msgBox) return;
        msgBox.textContent = message;
        msgBox.className   = `form-message ${type}`;
        msgBox.style.display = 'block';
        msgBox.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
        msgBox.focus();
    };

    const hideMessage = () => {
        if (msgBox) {
            msgBox.style.display = 'none';
            msgBox.className = 'form-message';
        }
    };


    /* ============================================
       SET LOADING STATE
       ============================================ */
    const setLoading = (loading) => {
        const btnText    = submitBtn.querySelector('.btn-text');
        const btnLoading = submitBtn.querySelector('.btn-loading');

        submitBtn.disabled = loading;
        submitBtn.classList.toggle('loading', loading);

        if (btnText)    btnText.style.display    = loading ? 'none' : '';
        if (btnLoading) btnLoading.style.display = loading ? 'inline' : 'none';
    };


    /* ============================================
       FORM SUBMIT HANDLER
       ============================================ */
    form.addEventListener('submit', async (e) => {
        e.preventDefault();
        hideMessage();

        if (!validateForm()) {
            showMessage('Please fix the errors above before submitting.', 'error');
            return;
        }

        setLoading(true);

        const formData = new FormData(form);
        formData.set('action', 'probusiness_contact_submit');
        formData.set('nonce',  ProBusinessData.nonce);

        try {
            const response = await fetch(ProBusinessData.ajaxUrl, {
                method: 'POST',
                body:   formData,
                headers: { 'X-Requested-With': 'XMLHttpRequest' },
            });

            if (!response.ok) {
                throw new Error(`HTTP error! status: ${response.status}`);
            }

            const data = await response.json();

            if (data.success) {
                showMessage(data.data.message || ProBusinessData.strings.success, 'success');
                form.reset();

                // Clear all field errors
                Object.keys(validators).forEach((name) => {
                    const field = form.querySelector(`[name="${name}"]`);
                    if (field) clearFieldError(field);
                });

                // Optional: fire analytics event
                if (typeof gtag !== 'undefined') {
                    gtag('event', 'form_submit', {
                        event_category: 'Contact',
                        event_label:    'ProBusiness Contact Form',
                    });
                }
            } else {
                showMessage(
                    (data.data && data.data.message) || ProBusinessData.strings.error,
                    'error'
                );
            }
        } catch (err) {
            console.error('[ProBusiness] Form submit error:', err);
            showMessage(ProBusinessData.strings.error, 'error');
        } finally {
            setLoading(false);
        }
    });


    /* ============================================
       CHARACTER COUNTER FOR MESSAGE FIELD
       ============================================ */
    const msgField = form.querySelector('#contact_message');
    if (msgField) {
        const counter = document.createElement('div');
        counter.style.cssText = 'font-size:12px;color:#9ca3af;text-align:right;margin-top:4px;';
        counter.textContent   = '0 / 5000';
        msgField.parentNode.appendChild(counter);

        msgField.addEventListener('input', () => {
            const len = msgField.value.length;
            counter.textContent = `${len} / 5000`;
            counter.style.color = len > 4500 ? '#ef4444' : '#9ca3af';
        });
    }

})();
