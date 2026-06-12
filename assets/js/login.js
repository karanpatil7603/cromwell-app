$(function () {
    var EMAIL_RE = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    function validateEmail(val) {
      if (!val)              return 'Email address is required.';
      if (!EMAIL_RE.test(val)) return 'Enter a valid email address.';
      return '';
    }
  
    function validatePassword(val) {
      if (!val)          return 'Password is required.';
      if (val.length < 6) return 'Password must be at least 6 characters.';
      return '';
    }
  
    // ── Field error helpers ─────────────────────────────────────────────────────
    function setError(fieldId, msg) {
      var $input = $('#' + fieldId);
      $input.toggleClass('is-invalid', !!msg).toggleClass('is-valid', !msg && $input.val() !== '');
      $('#' + fieldId + 'Error').text(msg || '');
    }
  
    function clearErrors() {
      ['email', 'password'].forEach(function (id) {
        $('#' + id).removeClass('is-invalid is-valid');
        $('#' + id + 'Error').text('');
      });
    }
  
    // ── Alert box ───────────────────────────────────────────────────────────────
    function showAlert(type, msg) {
      var ok = (type === 'success');
      $('#alertBox')
        .removeClass('alert-success alert-danger')
        .addClass(ok ? 'alert-success' : 'alert-danger')
        .show();
      $('#alertIcon').attr('class', ok
        ? 'bi bi-check-circle-fill me-2'
        : 'bi bi-exclamation-triangle-fill me-2');
      $('#alertMsg').text(msg);
    }
  
    function hideAlert() {
      $('#alertBox').hide().removeClass('alert-success alert-danger');
    }
  
    // ── Inline validation (live, on blur) ────────────────────────────────────────
    $('#email').on('blur input', function () {
      setError('email', validateEmail($(this).val().trim()));
    });
  
    $('#password').on('blur input', function () {
      setError('password', validatePassword($(this).val()));
    });
  
    // ── Password show / hide ────────────────────────────────────────────────────
    $('#pwToggle').on('click', function () {
      var $inp   = $('#password');
      var $icon  = $('#pwToggleIcon');
      var hidden = $inp.attr('type') === 'password';
  
      $inp.attr('type', hidden ? 'text' : 'password');
      $icon.toggleClass('bi-eye', !hidden).toggleClass('bi-eye-slash', hidden);
      $(this).attr('aria-label', hidden ? 'Hide password' : 'Show password');
    });
  
    // ── Submit via AJAX ─────────────────────────────────────────────────────────
    
  });


  $(document).ready(function () {

    $('#loginForm').on('submit', function (e) {

        e.preventDefault();

        $('.invalid-feedback').text('');
        $('.form-control').removeClass('is-invalid');

        let email = $('#email').val().trim();
        let password = $('#password').val();

        let hasError = false;

        if (!email) {
            $('#email').addClass('is-invalid');
            $('#emailError').text('Email is required');
            hasError = true;
        }

        if (!password) {
            $('#password').addClass('is-invalid');
            $('#passwordError').text('Password is required');
            hasError = true;
        }

        if (hasError) {
            return;
        }

        $('#submitBtn').prop('disabled', true);
        $('#submitText').text('Signing In...');
        $('#submitSpinner').removeClass('d-none');

        $.ajax({
            url: APP_URL + '/action/checkLogin.php',
            type: 'POST',
            contentType: 'application/json',
            dataType: 'json',

            data: JSON.stringify({
                email: email,
                password: password
            }),

            success: function (response) {

                if (response.success) {

                    $('#alertBox')
                        .removeClass('alert-danger')
                        .addClass('alert-success')
                        .text(response.message)
                        .show();

                    setTimeout(function () {
                        window.location.href = response.redirect;
                    }, 1000);

                } else {

                    if (response.errors) {

                        if (response.errors.email) {
                            $('#email')
                                .addClass('is-invalid');

                            $('#emailError')
                                .text(response.errors.email);
                        }

                        if (response.errors.password) {
                            $('#password')
                                .addClass('is-invalid');

                            $('#passwordError')
                                .text(response.errors.password);
                        }
                    }

                    $('#alertBox')
                        .removeClass('alert-success')
                        .addClass('alert-danger')
                        .text(response.message)
                        .show();

                    resetButton();
                }
            },

            error: function () {

                $('#alertBox')
                    .removeClass('alert-success')
                    .addClass('alert-danger')
                    .text('Something went wrong. Please try again.')
                    .show();

                resetButton();
            }
        });

    });

    function resetButton() {
        $('#submitBtn').prop('disabled', false);
        $('#submitText').text('Sign In');
        $('#submitSpinner').addClass('d-none');
    }

    $('#pwToggleBtn').on('click', function () {

        let password = $('#password');

        if (password.attr('type') === 'password') {
            password.attr('type', 'text');
        } else {
            password.attr('type', 'password');
        }
    });

});