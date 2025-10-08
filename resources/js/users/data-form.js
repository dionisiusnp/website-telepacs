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

      const isEdit = typeof userId !== 'undefined' && userId; // dari Blade edit
      const url = isEdit ? `${updateUrl}/${userId}` : storeUrl;
      const method = isEdit ? 'PUT' : 'POST';

      $.ajax({
        url: url,
        method: method,
        data: data,
        success: function (response) {
          Swal.fire({
            icon: 'success',
            title: isEdit ? 'Updated!' : 'Saved!',
            text: `User has been successfully ${isEdit ? 'updated' : 'created'}.`,
            timer: 2000,
            showConfirmButton: false
          });
          setTimeout(() => {
            window.location.href = dataUrl;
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
