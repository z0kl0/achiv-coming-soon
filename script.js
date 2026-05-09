document.addEventListener('DOMContentLoaded', () => {
  const form = document.getElementById('achiv-notify-form');
  const messageBox = document.getElementById('form-message');
  const submitButton = document.querySelector('.btn-submit'); 

  if (form) {
    form.addEventListener('submit', function(e) {
      e.preventDefault(); 

      // Change button state
      const originalBtnText = submitButton.textContent;
      submitButton.textContent = '[SENDING...]';
      submitButton.disabled = true;
      messageBox.textContent = ''; 

      const formData = new FormData(form);

      // Send data to PHP
      fetch('process-email.php', {
        method: 'POST',
        body: formData
      })
      .then(response => response.json())
      .then(data => {
        messageBox.textContent = data.message;

        if (data.status === 'success') {
          messageBox.style.color = '#000000'; // Success text color
          form.reset(); 
        } else {
          messageBox.style.color = '#d32f2f'; // Error text color
        }
      })
      .catch(error => {
        messageBox.textContent = 'SYSTEM ERROR. PLEASE TRY AGAIN.';
        messageBox.style.color = '#d32f2f';
      })
      .finally(() => {
        // Restore button state
        submitButton.textContent = originalBtnText;
        submitButton.disabled = false;
      });
    });
  }
}); 