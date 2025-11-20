import Swal from 'sweetalert2';

document.addEventListener('DOMContentLoaded', function () {
    const forms = document.querySelectorAll('.setting-form');
    
    forms.forEach(form => {
        // Debug form data on load
        console.log('PACS Form found on page load');
        const inputs = form.querySelectorAll('input, select');
        inputs.forEach(input => {
            console.log('PACS Input on load:', input.name, 'Value:', input.value);
        });
        
        form.addEventListener('submit', function (e) {
            try {
                e.preventDefault();
                
                console.log('PACS Form submission started');
                const submitBtn = form.querySelector('button[type="submit"]');
                const originalBtnText = submitBtn.innerHTML;
                const formData = new FormData(form);
                const url = form.getAttribute('action');
                
                // Disable button & show loading
                submitBtn.disabled = true;
                submitBtn.innerHTML = '<i class="mdi mdi-loading mdi-spin"></i> Saving...';
                
                // Clear previous errors
                form.querySelectorAll('.invalid-feedback').forEach(el => el.remove());
                form.querySelectorAll('.is-invalid').forEach(el => el.classList.remove('is-invalid'));
                
                axios.post(url, formData)
                    .then(response => {
                        console.log('PACS Response received:', response.data);
                        
                        // Update form values dengan data baru
                        if (response.data.settings) {
                            Object.keys(response.data.settings).forEach(key => {
                                const input = form.querySelector(`[name="settings[${key}]"]`);
                                if (input && response.data.settings[key] !== undefined) {
                                    console.log('Updating PACS input:', key, 'to value:', response.data.settings[key]);
                                    
                                    // Handle different input types
                                    if (input.type === 'radio') {
                                        // For radio buttons, check the correct one
                                        const radioInputs = form.querySelectorAll(`[name="settings[${key}]"]`);
                                        radioInputs.forEach(radio => {
                                            radio.checked = (radio.value == response.data.settings[key]);
                                        });
                                    } else {
                                        // For text, number, select, file inputs
                                        input.value = response.data.settings[key];
                                    }
                                }
                            });
                        }
                        
                        // Reset button dulu sebelum modal
                        if (submitBtn) {
                            submitBtn.disabled = false;
                            submitBtn.innerHTML = originalBtnText;
                        }
                    
                    // Show success modal (like user creation)
                    Swal.fire({
                        icon: 'success',
                        title: 'Saved!',
                        text: response.data.message || 'Settings updated successfully',
                        showConfirmButton: true,
                        confirmButtonText: 'OK'
                    }).then((result) => {
                        if (result.isConfirmed) {
                            window.location.reload();
                        }
                    });
                    })
                    .catch(error => {
                        console.error('PACS Error caught:', error);
                        if (error.response && error.response.status === 422) {
                            // Validation errors
                            const errors = error.response.data.errors;
                            Object.keys(errors).forEach(key => {
                                const input = form.querySelector(`[name="${key}"]`);
                                if (input) {
                                    input.classList.add('is-invalid');
                                    const errorDiv = document.createElement('div');
                                    errorDiv.className = 'invalid-feedback';
                                    errorDiv.innerText = errors[key][0];
                                    input.parentNode.appendChild(errorDiv);
                                }
                            });
                            
                            Swal.fire({
                                icon: 'error',
                                title: 'Validation Error',
                                text: 'Please check your input.',
                                confirmButtonText: 'Ok'
                            });
                        } else {
                            Swal.fire({
                                icon: 'error',
                                title: 'Error',
                                text: error.response?.data?.message || 'Something went wrong!',
                                confirmButtonText: 'Ok'
                            });
                        }
                    })
                    .finally(() => {
                        // Reset button
                        console.log('PACS Finally block executing');
                        if (submitBtn) {
                            submitBtn.disabled = false;
                            submitBtn.innerHTML = originalBtnText;
                        }
                    });
            } catch (error) {
                console.error('PACS Submit handler error:', error);
                // Reset button on error
                const submitBtn = form.querySelector('button[type="submit"]');
                if (submitBtn) {
                    submitBtn.disabled = false;
                    submitBtn.innerHTML = 'Save Settings';
                }
            }
        });
    });
});