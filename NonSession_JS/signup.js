// Get the date input element
const bdateInput = document.getElementById('bdate');

// Calculate the latest acceptable birth date for a 16-year-old
const today = new Date();
const minYear = 1950;
const maxDate = new Date(today.getFullYear() - 16, today.getMonth(), today.getDate());

// Set the min and max attributes for the date input
bdateInput.min = `${minYear}-01-01`;
bdateInput.max = maxDate.toISOString().split('T')[0];

// Optional: Add a custom error message if the date is out of range
bdateInput.addEventListener('input', () => {
    const selectedDate = new Date(bdateInput.value);
    if (selectedDate > maxDate) {
        bdateInput.setCustomValidity('You must be at least 16 years old.');
    } else if (selectedDate.getFullYear() < minYear) {
        bdateInput.setCustomValidity('Date cannot be before January 1, 1950.');
    } else {
        bdateInput.setCustomValidity('');
    }
});

let popup = document.getElementById("popup");

function openPopup(){
    popup.classList.add("open-popup");
}

function closePopup(){
    popup.classList.remove("open-popup");
}

