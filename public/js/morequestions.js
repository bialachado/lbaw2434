document.addEventListener('DOMContentLoaded', function () {
    let offset = 10; // Start after the first 10 questions
    const limit = 10; // Number of questions to fetch per request
    let isLoading = false;

    // Function to load more questions
    const loadMoreQuestions = async () => {
        if (isLoading) return;
        isLoading = true;
        document.getElementById('loader').style.display = 'block';

        try {
            const response = await fetch(`/load-more-questions?offset=${offset}`);
            if (response.ok) {
                const questions = await response.json();
                const questionList = document.getElementById('question-list');

                questions.forEach(question => {
                    const tags = question.tags.map(tag => `<span>${tag.acronym} (${tag.full_name})</span>`).join(' ');
                    
                    // Safely access the author's name, with fallback to 'Unknown' if not available
                    const authorName = question.author && question.author.name ? question.author.name : 'Unknown';
                
                    const questionHTML = `
                    <li>
                        <div class="tags">${tags}</div>
                        <a href="/questions/${question.question_id}">
                            <h3>${question.title}</h3>
                        </a>
                        <p>${question.content.substring(0, 100)}...</p>
                        <small>Posted by ${authorName} on ${question.created_date ? new Date(question.created_date).toLocaleDateString() : 'Date not available'}</small>
                    </li>
                    `;
                    document.getElementById('question-list').insertAdjacentHTML('beforeend', questionHTML);
                });
                

                // Update offset for next batch
                offset += limit;

                // Hide loader if no more questions
                if (questions.length < limit) {
                    window.removeEventListener('scroll', handleScroll);
                }
            }
        } catch (error) {
            console.error('Error fetching questions:', error);
        } finally {
            isLoading = false;
            document.getElementById('loader').style.display = 'none';
        }
    };

    // Infinite scroll handler
    const handleScroll = () => {
        const { scrollTop, scrollHeight, clientHeight } = document.documentElement;
        if (scrollTop + clientHeight >= scrollHeight - 50) {
            loadMoreQuestions();
        }
    };

    // Attach scroll event listener
    window.addEventListener('scroll', handleScroll);
});

