function updateDateTime() {
    const now = new Date();

    // Use French locale for day of week and month names, similar to the target site
    const optionsDayOfWeek = { weekday: 'long' };
    const optionsMonth = { month: 'long' };

    const dayOfWeek = now.toLocaleDateString('fr-FR', optionsDayOfWeek);
    const month = now.toLocaleDateString('fr-FR', optionsMonth);
    const dayOfMonth = now.getDate();
    const year = now.getFullYear();

    // Format time with leading zeros
    const hours = now.getHours().toString().padStart(2, '0');
    const minutes = now.getMinutes().toString().padStart(2, '0');
    const seconds = now.getSeconds().toString().padStart(2, '0');

    // Update the HTML elements
    document.getElementById('dayOfWeek').textContent = dayOfWeek;
    document.getElementById('month').textContent = month;
    document.getElementById('dayOfMonth').textContent = dayOfMonth;
    document.getElementById('year').textContent = year;
    document.getElementById('time').textContent = `${hours}:${minutes}:${seconds}`;
}

// Update immediately on page load
updateDateTime();

// Update the time every second
setInterval(updateDateTime, 1000);