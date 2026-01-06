/**
 * Patient Edit Form Script
 */
'use strict';

//Jquery to handle the patient edit form

$(function () {
  $('#btn-save').on('click', function () {
    const data = {
      user_id: $('#user_id').val(),
      _token: $('meta[name="csrf-token"]').attr('content')
    };

    $.ajax({
      url: `${updateUrl}/${patientId}`,
      method: 'PUT',
      data: data,
      success: function (response) {
        Swal.fire({
          icon: 'success',
          title: 'Updated!',
          text: 'Patient has been successfully updated.',
          timer: 2000,
          showConfirmButton: false
        });
        setTimeout(() => {
          window.location.href = dataUrl;
        }, 2000);
      },
      error: function (xhr) {
        let msg = 'Failed to update patient.';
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