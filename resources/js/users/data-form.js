/**
 * App eCommerce Add Product Script
 */
'use strict';

let quillInstance = null;

//Javascript to handle the e-commerce product add page
if (document.getElementById('user-form')) {
(function () {
  // Comment editor
  const addressEditor = document.querySelector('.address-editor');

  if (addressEditor) {
    quillInstance = new Quill(addressEditor, {
        modules: { toolbar: '.address-toolbar' },
        placeholder: 'Input account address',
        theme: 'snow'
      });
  }

  const userDateList = document.querySelectorAll('.date-picker');
  
  // Datepicker
  const date = new Date();

  // Datepicker
  if (userDateList) {
    userDateList.forEach(function (userDateEl) {
      userDateEl.flatpickr({
        monthSelectorType: 'static',
        defaultDate: date
      });
    });
  }
})();

//Jquery to handle the e-commerce product add page

$(function () {
  const fv = FormValidation.formValidation(formUser, {
      fields: {
        password: {
          validators: {
            notEmpty: {
              message: 'Please enter a password'
            },
            stringLength: {
              min: 8,
              message: 'Password must be at least 8 characters'
            }
          }
        },
        confirm_password: {
          validators: {
            notEmpty: {
              message: 'Please confirm your password'
            },
            identical: {
              compare: () => formUser.querySelector('[name="password"]').value,
              message: 'Passwords do not match'
            }
          }
        }
      },
      plugins: {
        trigger: new FormValidation.plugins.Trigger(),
        bootstrap5: new FormValidation.plugins.Bootstrap5({
          eleValidClass: '',
          rowSelector: '.form-password-toggle'
        }),
        autoFocus: new FormValidation.plugins.AutoFocus()
      }
    });

  $('#btn-save').on('click', function () {
      const data = {
        name: $('#name').val(),
        email: $('#email').val(),
        phone: $('#phone').val(),
        birth_date: $('#birth_date').val(),
        password: $('#password').val(),
        confirm_password: $('#confirm_password').val(),
        address: quillInstance ? quillInstance.root.innerHTML : null,
        _token: $('meta[name="csrf-token"]').attr('content')
      };

      $.ajax({
        url: storeUrl,
        method: 'POST',
        data: data,
        success: function (response) {
          Swal.fire({
            icon: 'success',
            title: 'Saved!',
            text: 'User has been successfully created.',
            timer: 2000,
            showConfirmButton: false
          });
          setTimeout(() => {
            window.location.href = "{{ route('users.index') }}";
          }, 2000);
        },
        error: function (xhr) {
          let msg = 'Failed to save user.';
          if (xhr.responseJSON && xhr.responseJSON.message) {
            msg = xhr.responseJSON.message;
          }
          Swal.fire({
            icon: 'error',
            title: 'Error',
            text: msg
          });
        }
      });
    });
});
}
