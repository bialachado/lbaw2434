document.addEventListener('DOMContentLoaded', function () {
    // Get all delete buttons
    const deleteButtons = document.querySelectorAll('.delete-answer-btn');

    // Add event listeners to each delete button
    deleteButtons.forEach(button => {
        button.addEventListener('click', function (e) {
            e.preventDefault(); // Prevent default form submission

            const answerId = button.getAttribute('data-answer-id'); // Get the answer ID
            const deleteUrl = `/answers/` + answerId; // Construct the delete URL

            // Make the DELETE request using Fetch API
            fetch(deleteUrl, {
                method: 'DELETE',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content') // CSRF Token
                }
            })
            .then(response => response.json()) // Parse the JSON response
            .then(data => {
                if (data.success) {
                    // Find the correct container by data-answer-id and animate it out
                    const answerElement = document.querySelector(`[data-answer-id="${answerId}"]`).closest('#container-answer-aa');
                    if (answerElement) {
                        // Add fade-out effect before removing
                        answerElement.style.transition = 'opacity 0.5s ease-out';
                        answerElement.style.opacity = '0';

                        setTimeout(() => {
                            answerElement.remove(); // Remove the container after animation
                        }, 500); // Duration of fade-out animation (500ms)

                    } else {
                        console.error(`Container with ID "container-answer-aa" not found for answer ID: ${answerId}`);
                    }
                } else {
                    alert(data.message || 'Failed to delete the answer.');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('An error occurred while trying to delete the answer.');
            });
        });
    });
});
