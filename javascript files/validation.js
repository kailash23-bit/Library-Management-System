function validateForm(formId) {
    const form = document.getElementById(formId);
    const inputs = form.querySelectorAll('input[required]');
    
    for(let input of inputs) {
        if(!input.value.trim()) {
            input.style.borderColor = 'red';
            return false;
        } else {
            input.style.borderColor = '#ddd';
        }
    }
    return true;
}