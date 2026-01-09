// Pass PHP data to JavaScript
const bookings = <?php echo json_encode($bookings); ?>;

// Helper function to parse date and ignore the time
function parseDate(dateStr) {
    const [year, month, day] = dateStr.split('-');
    return new Date(year, month - 1, day); // Return date without time
}

// Current month and year
let currentDate = new Date();
let currentMonth = currentDate.getMonth(); // 0-based (0 = January, 11 = December)
let currentYear = currentDate.getFullYear();

// Render calendar
function renderCalendar(month, year) {
    const daysContainer = document.querySelector('.days');
    const monthLabel = document.querySelector('.month');

    // Get the first and last days of the selected month
    const firstDay = new Date(year, month, 1);
    const lastDay = new Date(year, month + 1, 0);

    // Get the name of the month and the year for display
    const monthNames = [
        'January', 'February', 'March', 'April', 'May', 'June',
        'July', 'August', 'September', 'October', 'November', 'December'
    ];
    monthLabel.textContent = `${monthNames[month]} ${year}`;

    // Clear previous calendar days
    daysContainer.innerHTML = '';

    // Add empty cells for the days before the start of the month
    for (let i = 0; i < firstDay.getDay(); i++) {
        const emptyCell = document.createElement('div');
        emptyCell.classList.add('day');
        daysContainer.appendChild(emptyCell);
    }

    // Create day cells for each day in the month
    for (let day = 1; day <= lastDay.getDate(); day++) {
        const dayCell = document.createElement('div');
        dayCell.classList.add('day');
        dayCell.textContent = day;

        // Create a span to hold booking names
        const namesContainer = document.createElement('div');
        namesContainer.classList.add('booking-names');
        dayCell.appendChild(namesContainer);

        // Check if this day is in the booking data
        const currentDate = new Date(year, month, day);
        bookings.forEach(booking => {
            const checkinDate = parseDate(booking.checkin); // Only the date part
            const checkoutDate = parseDate(booking.checkout); // Only the date part

            // Apply 'checkin' class to the check-in date
            if (currentDate.getTime() === checkinDate.getTime()) {
                dayCell.classList.add('checkin');
                const nameSpan = document.createElement('span');
                nameSpan.textContent = `Check-in: ${booking.fname}`;
                namesContainer.appendChild(nameSpan);
            }

            // Apply 'checkout' class to the checkout date
            if (currentDate.getTime() === checkoutDate.getTime()) {
                dayCell.classList.add('checkout');
                const nameSpan = document.createElement('span');
                nameSpan.textContent = `Check-out: ${booking.fname}`;
                namesContainer.appendChild(nameSpan);
            }

            // Apply styles to days between checkin and checkout (inclusive)
            if (currentDate > checkinDate && currentDate < checkoutDate) {
                dayCell.classList.add('booked');
                const nameSpan = document.createElement('span');
                nameSpan.textContent = `${booking.fname}`;
                namesContainer.appendChild(nameSpan);
            }
        });

        daysContainer.appendChild(dayCell);
    }
}

// Function to navigate months
function changeMonth(offset) {
    currentMonth += offset;

    // Handle year changes
    if (currentMonth < 0) {
        currentMonth = 11;
        currentYear -= 1;
    } else if (currentMonth > 11) {
        currentMonth = 0;
        currentYear += 1;
    }

    // Render calendar for the updated month and year
    renderCalendar(currentMonth, currentYear);
}

// Add event listeners for navigation buttons
document.querySelector('.btn.prev').addEventListener('click', () => changeMonth(-1));
document.querySelector('.btn.next').addEventListener('click', () => changeMonth(1));
document.querySelector('.btn.today').addEventListener('click', () => {
    currentDate = new Date(); // Reset to today
    currentMonth = currentDate.getMonth();
    currentYear = currentDate.getFullYear();
    renderCalendar(currentMonth, currentYear);
});

// Initial render for the current month and year
renderCalendar(currentMonth, currentYear);
