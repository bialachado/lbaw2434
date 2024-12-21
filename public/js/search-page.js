document.addEventListener('DOMContentLoaded', function () {
    function toggleColumns(filter) {
        const questionsColumn = document.querySelector('.result-columns .column:nth-child(1)');
        const usersColumn = document.querySelector('.result-columns .column:nth-child(2)');
        const element = document.querySelector('.result-columns');

        // Normalize filter value for comparison
        const normalizedFilter = decodeURIComponent(filter).toLowerCase();

        if (normalizedFilter === 'questions' || normalizedFilter === 'verified_answers') {
            // Show only questions column
            questionsColumn.classList.remove('hidden');
            usersColumn.classList.add('hidden');
            element.style.display = 'block'; // Ensure block layout
        } else if (normalizedFilter === 'users') {
            // Show only users column
            questionsColumn.classList.add('hidden');
            usersColumn.classList.remove('hidden');
            element.style.display = 'block'; // Ensure block layout
        } else {
            // Show both columns
            questionsColumn.classList.remove('hidden');
            usersColumn.classList.remove('hidden');
            element.style.display = 'flex'; // Restore flex layout
        }
    }

    // Add event listeners to filter buttons
    document.querySelectorAll('.filter-buttons .btn').forEach((button) => {
        button.addEventListener('click', function (event) {
            event.preventDefault(); // Prevent page reload
            const filter = this.getAttribute('href').split('=')[2];
            toggleColumns(filter);
        });
    });

    // Apply initial filter based on URL
    const urlParams = new URLSearchParams(window.location.search);
    const filter = urlParams.get('filter') || 'all';
    toggleColumns(filter);
});
