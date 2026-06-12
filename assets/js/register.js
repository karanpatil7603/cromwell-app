$(function () {

  var NAME_RE   = /^[A-Za-z]+$/;        
  var MOBILE_RE = /^[6-9][0-9]{9}$/;    
  var EMAIL_RE  = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
  var PASSWORD_MIN_LEN = 14;

  $('#password').closest('.col-md-6').append(
    '<div id="pw-strength-bar" style="height:4px;border-radius:2px;margin-top:6px;background:#333;overflow:hidden;">' +
      '<div id="pw-strength-fill" style="height:100%;width:0;border-radius:2px;transition:width .3s,background-color .3s;"></div>' +
    '</div>' +
    '<div id="pw-strength-label" style="font-size:.72rem;margin-top:3px;min-height:1rem;"></div>'
  );

  function getStrength(pw) {
    if (!pw) return { pct: 0, label: '', color: '' };
    var score = 0;
    if (pw.length >= 8)            score++;
    if (pw.length >= 12)           score++;
    if (/[A-Z]/.test(pw))          score++;
    if (/[0-9]/.test(pw))          score++;
    if (/[^A-Za-z0-9]/.test(pw))   score++;

    var levels = [
      { pct:  0, label: '',       color: '' },
      { pct: 25, label: 'Weak',   color: '#e74c3c' },
      { pct: 45, label: 'Fair',   color: '#e67e22' },
      { pct: 65, label: 'Good',   color: '#f1c40f' },
      { pct: 85, label: 'Strong', color: '#2ecc71' },
      { pct:100, label: 'Strong', color: '#2ecc71' },
    ];
    return levels[score];
  }

  $('#password').on('input', function () {
    var pw  = $(this).val();
    var res = getStrength(pw);

    $('#pw-strength-fill').css({ width: res.pct + '%', 'background-color': res.color });
    $('#pw-strength-label').text(res.label).css('color', res.color || '#888');
    if ($('#password_confirm').val()) {
      checkPasswordMatch();
    }
  });


  function checkPasswordMatch() {
    var pw  = $('#password').val();
    var pc  = $('#password_confirm').val();

    if (!pc) {
      $('#password_confirm').removeClass('is-invalid is-valid');
      $('#err-password_confirm').removeClass('show').text('');
      return;
    }

    if (pw === pc) {
      $('#password_confirm').removeClass('is-invalid').addClass('is-valid');
      $('#err-password_confirm').removeClass('show').text('');
    } else {
      $('#password_confirm').removeClass('is-valid').addClass('is-invalid');
      $('#err-password_confirm').addClass('show').text('Passwords do not match.');
    }
  }

  $('#password_confirm').on('input', checkPasswordMatch);

  $(document).on('click', '.pw-toggle, .pw-toggle *', function () {
    var $btn    = $(this).closest('.pw-toggle');
    var targetId = $btn.data('target');
    var $input  = $('#' + targetId);
    var $icon   = $btn.find('i');

    if ($input.length === 0) return; 

    if ($input.attr('type') === 'password') {
      $input.attr('type', 'text');
      $icon.removeClass('bi-eye').addClass('bi-eye-slash');
    } else {
      $input.attr('type', 'password');
      $icon.removeClass('bi-eye-slash').addClass('bi-eye');
    }
  });


  $('#avatarInput').on('change', function () {
    var file = this.files[0];
    if (!file) return;

    if (file.size > 2 * 1024 * 1024) {
      setFieldError('profile_image', 'Image must be under 2 MB.');
      $(this).val('');
      return;
    }

    var allowed = ['image/jpeg', 'image/png', 'image/webp', 'image/gif'];
    if (allowed.indexOf(file.type) === -1) {
      setFieldError('profile_image', 'Only JPG, PNG, WEBP or GIF images are allowed.');
      $(this).val('');
      return;
    }

    $('#err-profile_image').removeClass('show').text('');

    var reader = new FileReader();
    reader.onload = function (e) {
      $('#avatarPreview').attr('src', e.target.result).show();
      $('#avatarInitials').hide();
    };
    reader.readAsDataURL(file);
  });

  // Update avatar initials from first name
  $('#first_name').on('input', function () {
    var v = $(this).val().trim();
    $('#avatarInitials').text(v ? v.charAt(0).toUpperCase() : 'U');
  });


  // =====================================================================
  //  ERROR HELPERS
  // =====================================================================
  function clearErrors() {
    $('.field-error').removeClass('show').text('');
    $('.form-control-custom, .select-custom').removeClass('is-invalid is-valid');
    $('#formAlertError').hide();
    $('#formAlertSuccess').hide();
  }

  function setFieldError(fieldId, message) {
    $('#' + fieldId).addClass('is-invalid').removeClass('is-valid');
    $('#err-' + fieldId).addClass('show').text(message);
  }

  function showBannerError(message) {
    $('#formAlertErrorText').text(message);
    $('#formAlertError').show();
  }

  function showBannerSuccess(message) {
    $('#formAlertSuccessText').text(message);
    $('#formAlertSuccess').show();
  }

  function validate() {
    var ok = true;

    var title      = $('#title').val();
    var firstName  = $('#first_name').val().trim();
    var middleName = $('#middle_name').val().trim();
    var lastName   = $('#last_name').val().trim();
    var email      = $('#email').val().trim();
    var password   = $('#password').val();
    var passwordC  = $('#password_confirm').val();
    var dob        = $('#date_of_birth').val();
    var mobile     = $('#mobile_no').val().trim();

    // Title
    if (!title) {
      setFieldError('title', 'Please select a title.');
      ok = false;
    }

    // First name
    if (!firstName) {
      setFieldError('first_name', 'First name is required.');
      ok = false;
    } else if (firstName.length > 50) {
      setFieldError('first_name', 'First name must be 50 characters or fewer.');
      ok = false;
    } else if (!NAME_RE.test(firstName)) {
      setFieldError('first_name', 'Only letters are allowed (no spaces, numbers, or symbols).');
      ok = false;
    }

    // Middle name (optional, letters only if provided)
    if (middleName) {
      if (middleName.length > 50) {
        setFieldError('middle_name', 'Middle name must be 50 characters or fewer.');
        ok = false;
      } else if (!NAME_RE.test(middleName)) {
        setFieldError('middle_name', 'Only letters are allowed (no spaces, numbers, or symbols).');
        ok = false;
      }
    }

    // Last name
    if (!lastName) {
      setFieldError('last_name', 'Last name is required.');
      ok = false;
    } else if (lastName.length > 50) {
      setFieldError('last_name', 'Last name must be 50 characters or fewer.');
      ok = false;
    } else if (!NAME_RE.test(lastName)) {
      setFieldError('last_name', 'Only letters are allowed (no spaces, numbers, or symbols).');
      ok = false;
    }

    // Email
    if (!email || !EMAIL_RE.test(email) || email.length > 255) {
      setFieldError('email', 'Enter a valid email address.');
      ok = false;
    }

    // Password length
    // if (password.length < PASSWORD_MIN_LEN) {
    //   setFieldError('password', 'Password must be at least ' + PASSWORD_MIN_LEN + ' characters.');
    //   ok = false;
    // }

    // Confirm password
    if (password !== passwordC) {
      setFieldError('password_confirm', 'Passwords do not match.');
      ok = false;
    }

    // Date of birth
    if (!dob) {
      setFieldError('date_of_birth', 'Date of birth is required.');
      ok = false;
    } else {
      var dobDate    = new Date(dob);
      var minAgeDate = new Date();
      minAgeDate.setFullYear(minAgeDate.getFullYear() - 13);

      if (isNaN(dobDate.getTime())) {
        setFieldError('date_of_birth', 'Enter a valid date.');
        ok = false;
      } else if (dobDate > minAgeDate) {
        setFieldError('date_of_birth', 'You must be at least 13 years old to register.');
        ok = false;
      }
    }

    // Mobile
    if (!mobile) {
      setFieldError('mobile_no', 'Mobile number is required.');
      ok = false;
    } else if (!MOBILE_RE.test(mobile)) {
      setFieldError('mobile_no', 'Enter a valid 10-digit mobile number starting with 6-9.');
      ok = false;
    }
    return ok;
  }


  // =====================================================================
  //  FORM SUBMIT
  // =====================================================================
  $('#registerForm').on('submit', function (e) {
    e.preventDefault();
    clearErrors();

    if (!validate()) {
      showBannerError('Please fix the errors highlighted below.');
      return;
    }

    var $btn = $('#registerSubmitBtn');
    $btn.prop('disabled', true).find('.btn-label').text('Creating account…');

    $.ajax({
      url:         $(this).attr('action'),
      type:        'POST',
      data:        new FormData(this),
      processData: false,
      contentType: false,
      dataType:    'json'
    })
    .done(function (res) {
      if (res.success) {
        showBannerSuccess(res.message || 'Account created successfully!');

        // reset form + UI
        $('#registerForm')[0].reset();
        $('#pw-strength-fill').css('width', '0');
        $('#pw-strength-label').text('');
        $('#avatarPreview').hide();
        $('#avatarInitials').show().text('U');

        if (res.redirect) {
          setTimeout(function () { window.location.href = res.redirect; }, 1200);
        }

      } else if (res.errors) {
        $.each(res.errors, function (field, msg) { setFieldError(field, msg); });
        showBannerError('Please fix the errors highlighted below.');

      } else {
        showBannerError(res.message || 'Something went wrong. Please try again.');
      }
    })
    .fail(function () {
      showBannerError('Unable to reach the server. Please try again.');
    })
    .always(function () {
      $btn.prop('disabled', false).find('.btn-label').text('Create Account');
    });
  });

  $('#first_name, #middle_name, #last_name').on('keyup input', function () {
    var cleaned = $(this).val().replace(/[^A-Za-z]/g, '');
    if (cleaned !== $(this).val()) {
      $(this).val(cleaned);
    }
  });

  // Mobile / other phone — digits only, max 10 characters
  $('#mobile_no, #other_phone').on('keyup input', function () {
    var cleaned = $(this).val().replace(/[^0-9]/g, '').slice(0, 10);
    if (cleaned !== $(this).val()) {
      $(this).val(cleaned);
    }
  });

}); // end document ready