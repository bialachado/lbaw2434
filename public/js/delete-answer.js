document.addEventListener('DOMContentLoaded', function () {
    // Get all delete buttons
    const deleteButtons = document.querySelectorAll('.delete-answer-btn');

    // Add event listeners to each delete button
    deleteButtons.forEach(button => {
        button.addEventListener('click', function (e) {
            e.preventDefault();

            const answerId = button.getAttribute('data-answer-id');  // Get the answer ID

            // Make sure the URL is correct for the delete request
            const deleteUrl = '/answers/' + answerId;  // Correct URL for deleting the answer

            // Create a new DELETE request using Fetch API
            fetch(deleteUrl, {
                method: 'DELETE',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content') // CSRF Token
                },
                body: JSON.stringify({
                    _token: document.querySelector('meta[name="csrf-token"]').getAttribute('content') // CSRF token
                })
            })
            .then(response => response.json())  // Parse the JSON response
            .then(data => {
                // Check if the response is successful
                if (data.success) {
                    const answerElement = button.closest('.answer-item');
                    if (answerElement) {
                        answerElement.remove();  // Remove the parent element of the button if found
                    } else {
                        console.error('Answer container not found');
                    }
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('An error occurred while trying to delete the answer.');
            });
        });
    });
});


