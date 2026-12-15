$(function () {
  // Date of birth cannot be in the future
  $('#dob').attr('max', new Date().toISOString().split('T')[0]);

  function setError($input, message) {
    const $field = $input.closest('.field');
    if (message) {
      $field.addClass('invalid').find('.error').first().text(message);
    } else {
      $field.removeClass('invalid').find('.error').first().text('');
    }
    return !message;
  }

  const rules = {
    name: function (v) {
      if (!v) return 'Please enter your full name.';
      if (!/^[A-Za-z .'-]{2,}$/.test(v)) return 'Use letters only (at least 2).';
    },
    dob: function (v) {
      if (!v) return 'Please select your date of birth.';
      if (new Date(v) > new Date()) return 'Date of birth cannot be in the future.';
    },
    email: function (v) {
      if (!v) return 'Please enter your email.';
      if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(v)) return 'Enter a valid email address.';
    },
    phone: function (v) {
      if (!v) return 'Please enter your phone number.';
      if (!/^[6-9]\d{9}$/.test(v)) return 'Enter a valid 10-digit mobile number.';
    },
    address: function (v) { if (v.length < 5) return 'Please enter your address.'; },
    course: function (v) { if (!v) return 'Please choose a course.'; },
    qual: function (v) { if (!v) return 'Please enter your last qualification.'; }
  };

  function validateField(name) {
    const $el = $('[name="' + name + '"]');
    return setError($el, rules[name]($.trim($el.val())));
  }

  // Validate as the user leaves each field
  $.each(rules, function (name) {
    $('[name="' + name + '"]').on('blur change', function () { validateField(name); });
  });

  $('#reg').on('submit', function (e) {
    let ok = true;
    $.each(rules, function (name) { if (!validateField(name)) ok = false; });

    if (!$('input[name="gender"]:checked').length) {
      setError($('input[name="gender"]').first(), 'Please select your gender.');
      ok = false;
    } else {
      setError($('input[name="gender"]').first(), '');
    }

    if (!$('#agree').is(':checked')) {
      setError($('#agree'), 'Please confirm the declaration.');
      ok = false;
    } else {
      setError($('#agree'), '');
    }

    if (!ok) {
      e.preventDefault();
      $('.invalid').first().find('input,select,textarea').first().trigger('focus');
    }
  });

  $('#reg').on('reset', function () {
    $('.field').removeClass('invalid').find('.error').text('');
  });
});
