// Add a console log to verify the script is loaded
console.log('Script loaded successfully');

document.addEventListener('DOMContentLoaded', function() {
    console.log('DOM fully loaded');
    // Education form functionality
    const addEducationBtn = document.getElementById('add-education-btn');
    const educationForm = document.getElementById('education-form');
    const cancelBtn = document.getElementById('cancel-btn');
    const formTitle = document.getElementById('form-title');
    const statusMessage = document.getElementById('status-message');

    // Function to show status message
    function showStatusMessage(message, type) {
        statusMessage.textContent = message;
        statusMessage.className = type;

        // Hide the message after 5 seconds
        setTimeout(function() {
            statusMessage.textContent = '';
            statusMessage.className = '';
        }, 5000);
    }

    // Function to reset the education form
    function resetEducationForm() {
        document.getElementById('education-id').value = '';
        document.getElementById('institution').value = '';
        document.getElementById('degree').value = '';
        document.getElementById('start_date').value = '';
        document.getElementById('end_date').value = '';
        document.getElementById('description').value = '';
        formTitle.textContent = 'Add New Educational Background';
    }

    // Show form when Add New Education button is clicked
    if (addEducationBtn && educationForm) {
        addEducationBtn.addEventListener('click', function() {
            resetEducationForm();
            educationForm.classList.add('active');
        });
    }

    // Hide form when Cancel button is clicked
    if (cancelBtn) {
        cancelBtn.addEventListener('click', function() {
            educationForm.classList.remove('active');
        });
    }

    // Check URL parameters for success or error messages
    const urlParams = new URLSearchParams(window.location.search);
    if (urlParams.has('success')) {
        showStatusMessage('Education saved successfully!', 'success');
    } else if (urlParams.has('error')) {
        showStatusMessage('Error saving education. Please try again.', 'error');
    }

    // Toggle skills form
    const skillsEditBtn = document.getElementById('skills-edit-btn');
    const skillsForm = document.getElementById('skills-form');

    if (skillsEditBtn && skillsForm) {
        skillsEditBtn.addEventListener('click', function() {
            skillsForm.classList.toggle('active');

            if (skillsForm.classList.contains('active')) {
                skillsEditBtn.textContent = 'Cancel';
            } else {
                skillsEditBtn.textContent = 'Edit';
            }
        });
    }
});

// Function to edit an education entry
function editEducation(id) {
    console.log('Editing education with ID:', id);

    // Show a loading message
    document.getElementById('status-message').textContent = 'Loading education data...';
    document.getElementById('status-message').className = 'info';

    // Fetch the education data using AJAX
    fetch('get_education.php?id=' + id)
        .then(response => {
            if (!response.ok) {
                throw new Error('Network response was not ok');
            }
            return response.json();
        })
        .then(data => {
            console.log('Received data:', data);

            // Clear the loading message
            document.getElementById('status-message').textContent = '';
            document.getElementById('status-message').className = '';

            if (data.error) {
                console.error('Error:', data.error);
                alert('Error: ' + data.error);
                return;
            }

            // Populate the form with the education data
            document.getElementById('education-id').value = data.id;
            document.getElementById('institution').value = data.institution;
            document.getElementById('degree').value = data.degree;

            // Extract year from dates for the year-only inputs
            if (data.start_date) {
                // Extract just the year from the date
                const startDate = new Date(data.start_date);
                if (!isNaN(startDate.getTime())) {
                    const startYear = startDate.getFullYear();
                    document.getElementById('start_date').value = startYear;
                }
            }

            if (data.end_date && data.end_date !== '0000-00-00') {
                // Extract just the year from the date
                const endDate = new Date(data.end_date);
                if (!isNaN(endDate.getTime())) {
                    const endYear = endDate.getFullYear();
                    document.getElementById('end_date').value = endYear;
                }
            } else {
                document.getElementById('end_date').value = '';
            }

            document.getElementById('description').value = data.description || '';

            // Change the form title
            document.getElementById('form-title').textContent = 'Edit Educational Background';

            // Show the form
            document.getElementById('education-form').classList.add('active');
        })
        .catch(error => {
            console.error('Error:', error);
            document.getElementById('status-message').textContent = 'Error fetching education data. Please try again.';
            document.getElementById('status-message').className = 'error';
        });
}