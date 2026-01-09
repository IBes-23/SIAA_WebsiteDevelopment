function toggleEdit() {
    const fields = document.querySelectorAll('#email, #password');
    const updateBtn = document.getElementById('updateBtn');
    
    // Toggle read-only attribute on input fields
    fields.forEach(field => {
        field.readOnly = !field.readOnly;
    });
    
    // Enable the "Update" button when fields are editable
    updateBtn.disabled = !updateBtn.disabled;
}

document.getElementById('showPassword').addEventListener('change', function () {
    var passwordField = document.getElementById('password');
    if (this.checked) {
        passwordField.type = 'text'; // Show password
    } else {
        passwordField.type = 'password'; // Hide password
    }
});
