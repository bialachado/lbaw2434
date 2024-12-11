function openModal() {
    document.getElementById('deleteModal').style.display = 'flex';
}


function closeModal() {
    document.getElementById('deleteModal').style.display = 'none';
}


function confirmDelete() {
    
    document.getElementById('deleteForm').submit();
}



$(document).ready(function () {
    // Toggle replies visibility and load them dynamically
    $('.toggle-replies').on('click', function () {
        const answerId = $(this).data('answer-id'); // Get the ID of the clicked answer
        const answerElement = $(this).closest('div'); // Get the parent answer element where the replies should be inserted
        const icon = $(this).find('.toggle-icon i'); // Find the toggle icon (chevron)
        const replyCount = $(this).find('.reply-count'); // Find the reply count text

        // Check if replies have already been loaded
        if (!answerElement.hasClass('loaded')) {
            // Fetch replies via fetch API
            fetch(`/answers/${answerId}/replies`)
                .then(response => response.json()) // Parse JSON response
                .then(replies => {
                    if (replies.length > 0) {
                        replies.forEach(reply => {
                            answerElement.append(`
                                <div class="reply" style="margin-bottom: 10px;">
                                    <p>${reply.content}</p>
                                    <small>Posted on ${new Date(reply.created_date).toLocaleDateString()}</small>
                                </div>
                            `);
                        });
                    } else {
                        answerElement.append('<p>No replies yet.</p>');
                    }

                    // Mark the answer as having loaded replies
                    answerElement.addClass('loaded');
                    
                    // Update the toggle icon and text
                    icon.removeClass('fa-chevron-down').addClass('fa-chevron-up');
                    replyCount.text(`${replies.length} replies`);
                    
                    // Make replies container visible
                    answerElement.find('.reply').show(); // Simply show the container
                })
                .catch(error => {
                    console.error('Error fetching replies:', error);
                    alert('Failed to load replies. Please try again.');
                });
        } else {
            // Toggle visibility if replies are already loaded
            answerElement.find('.reply').toggle(); // Show or hide the replies directly beneath the answer

            // Toggle the icon direction
            if (icon.hasClass('fa-chevron-down')) {
                icon.removeClass('fa-chevron-down').addClass('fa-chevron-up');
            } else {
                icon.removeClass('fa-chevron-up').addClass('fa-chevron-down');
            }
        }
    });
});