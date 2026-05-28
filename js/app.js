

document.addEventListener('DOMContentLoaded', function() {
    
     //FRONTEND FORM VALIDATION 
    const taskForm = document.getElementById('taskForm');
    const titleInput = document.getElementById('title');

    if (taskForm) {
        taskForm.addEventListener('submit', function(event) {
            const titleValue = titleInput.value.trim();

            if (titleValue === '') {
                event.preventDefault(); 
                alert('Error: Task Title cannot be empty!');
                titleInput.focus();
                return;
            }

            if (titleValue.length < 3) {
                event.preventDefault(); 
                alert('Error: Task Title must be at least 3 characters long!');
                titleInput.focus();
                return;
            }
        });
    }

    //DYNAMIC LIVE SEARCH 
    const searchInput = document.getElementById('taskSearch');
    
    if (searchInput) {
        searchInput.addEventListener('keyup', function() {
            const searchQuery = this.value.toLowerCase();
            const taskRows = document.querySelectorAll('.task-row');

            taskRows.forEach(row => {
                const titleText = row.querySelector('.task-title').textContent.toLowerCase();

                if (titleText.includes(searchQuery)) {
                    row.style.display = ''; 
                } else {
                    row.style.display = 'none'; 
                }
            });
        });
    }
});