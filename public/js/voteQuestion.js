/*
document.addEventListener('DOMContentLoaded', function () {
    const voteButtons = document.querySelectorAll('.vote-btn');

    voteButtons.forEach(button => {
        button.addEventListener('click', function () {
            const questionId = this.dataset.questionId;
            const voteType = this.dataset.vote; // 1 = Upvote, 0 = Downvote
            const url = `/questions/${questionId}/vote`;

            fetch(url, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({ vote_type: voteType }),
            })
            .then(response => response.json())
            .then(data => {
                if (data.status === 'success') {
                    // Atualiza os contadores de votos
                    document.querySelector(`#upvotes-${questionId}`).textContent = data.upvotes;
                    document.querySelector(`#downvotes-${questionId}`).textContent = data.downvotes;
                } else {
                    console.error('Vote failed:', data.message);
                    alert('Unable to process your vote. Try again!');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('An error occurred while processing your vote.');
            });
        });
    });
});
*/

document.addEventListener('DOMContentLoaded', function () {
    // Votos em Questões
    const questionVoteButtons = document.querySelectorAll('.vote-btn');

    questionVoteButtons.forEach(button => {
        button.addEventListener('click', async function (e) {
            e.preventDefault();

            const questionId = button.dataset.questionId;
            const voteType = button.dataset.vote;

            try {
                const response = await fetch(`/questions/${questionId}/vote`, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                        'Content-Type': 'application/json',
                    },
                    body: JSON.stringify({ vote_type: voteType }),
                });

                const result = await response.json();
                if (result.status === 'success') {
                    document.getElementById(`upvotes-${questionId}`).textContent = result.upvotes;
                    document.getElementById(`downvotes-${questionId}`).textContent = result.downvotes;
                } else {
                    alert(result.message || 'An error occurred.');
                }
            } catch (error) {
                console.error('Error:', error);
                alert('Error communicating with the server.');
            }
        });
    });

    // Votos em Respostas
    const answerVoteButtons = document.querySelectorAll('.answer-vote-btn');

    answerVoteButtons.forEach(button => {
        button.addEventListener('click', async function (e) {
            e.preventDefault();

            const answerId = button.dataset.answerId;
            const voteType = button.dataset.voteType;

            try {
                const response = await fetch(`/answers/${answerId}/vote`, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                        'Content-Type': 'application/json',
                    },
                    body: JSON.stringify({ vote_type: voteType }),
                });

                const result = await response.json();
                if (result.status === 'success') {
                    document.getElementById(`upvotes-answer-${answerId}`).textContent = result.upvotes;
                    document.getElementById(`downvotes-answer-${answerId}`).textContent = result.downvotes;
                } else {
                    alert(result.message || 'An error occurred.');
                }
            } catch (error) {
                console.error('Error:', error);
                alert('Error communicating with the server.');
            }
        });
    });
});

