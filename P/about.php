<?php
include 'db/db_conn.php';
include 'db/header.php';

// Process form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Check if we're deleting an education entry
    if (isset($_POST['delete_id'])) {
        $delete_id = $conn->real_escape_string($_POST['delete_id']);
        $sql = "DELETE FROM education WHERE id = $delete_id";

        if ($conn->query($sql) === TRUE) {
            // Redirect to prevent form resubmission with success parameter
            header("Location: about.php?success=1");
            exit();
        } else {
            // Redirect with error parameter
            header("Location: about.php?error=1");
            exit();
        }
    } else {
        // Adding or updating education entry
        $school = $conn->real_escape_string($_POST['school']);
        $program = !empty($_POST['program']) ? $conn->real_escape_string($_POST['program']) : 'N/A'; // Default value if empty

        $start_year = !empty($_POST['start_year']) ? $conn->real_escape_string($_POST['start_year']) : NULL;
        $end_year = !empty($_POST['end_year']) ? $conn->real_escape_string($_POST['end_year']) : NULL;

        $description = $conn->real_escape_string($_POST['description']);
        $id = isset($_POST['id']) ? $conn->real_escape_string($_POST['id']) : null;

        if ($id) {
            // Update existing record
            $sql = "UPDATE education SET
                    school = '$school',
                    program = '$program',
                    start_year = '$start_year',
                    end_year = '$end_year',
                    description = '$description'
                    WHERE id = $id";
        } else {
            // Insert new record
            $sql = "INSERT INTO education (school, program, start_year, end_year, description)
                    VALUES ('$school', '$program', '$start_year', '$end_year', '$description')";
        }

        if ($conn->query($sql) === TRUE) {
            // Redirect to prevent form resubmission with success parameter
            header("Location: about.php?success=1");
            exit();
        } else {
            // Redirect with error parameter
            header("Location: about.php?error=1&msg=" . urlencode($conn->error));
            exit();
        }
    }
}

// Get education data
$sql = "SELECT * FROM education ORDER BY id DESC";
$result = $conn->query($sql);
?>

<h2 class="section-title">Educational Background</h2>

<?php if ($result->num_rows > 0): ?>
    <?php while($row = $result->fetch_assoc()): ?>
        <div class="education-item">
            <div class="education-actions">
                <button type="button" class="btn-edit" onclick="editEducation(<?php echo $row['id']; ?>)">Edit</button>
                <form action="about.php" method="post" style="display: inline;">
                    <input type="hidden" name="delete_id" value="<?php echo $row['id']; ?>">
                    <button type="submit" class="btn-delete" onclick="return confirm('Are you sure you want to delete this education entry?')">Delete</button>
                </form>
            </div>
            <h3 class="school-name"><?php echo htmlspecialchars($row['school']); ?></h3>
            <?php if ($row['program'] != 'N/A'): ?>
                <h4><?php echo htmlspecialchars($row['program']); ?></h4>
            <?php endif; ?>
            <p class="education-date">
                <?php
                    echo $row['start_year'] . ' - ';
                    echo ($row['end_year'] && $row['end_year'] != '0000') ? $row['end_year'] : 'Present';
                ?>
            </p>
            <p><?php echo nl2br(htmlspecialchars($row['description'])); ?></p>
        </div>
    <?php endwhile; ?>
<?php else: ?>
    <p>No educational background information available.</p>
<?php endif; ?>

<button id="add-education-btn" class="btn">Add New Education</button>

<div id="education-form" class="form-container">
    <h3 id="form-title">Add New Educational Background</h3>
    <form action="about.php" method="post">
        <input type="hidden" id="education-id" name="id" value="">

        <div class="form-group">
            <label for="school">School</label>
            <input type="text" id="school" name="school" class="form-control" placeholder="Enter school name" required>
        </div>

        <div class="form-group">
            <label for="program">Program</label>
            <input type="text" id="program" name="program" class="form-control" placeholder="Enter your program (e.g., Bachelor of Science in Information Technology)">
        </div>

        <div class="form-group">
            <label for="start_year">Start Year</label>
            <input type="text" id="start_year" name="start_year" class="form-control" placeholder="Enter year (e.g., 2018)" pattern="[0-9]+" required>
        </div>

        <div class="form-group">
            <label for="end_year">End Year</label>
            <input type="text" id="end_year" name="end_year" class="form-control" placeholder="Enter year or leave blank for Present" pattern="[0-9]*">
        </div>

        <div class="form-group">
            <label for="description">Description</label>
            <textarea id="description" name="description" class="form-control" rows="4"></textarea>
        </div>

        <button type="submit" class="btn">Save</button>
        <button type="button" id="cancel-btn" class="btn btn-secondary">Cancel</button>
    </form>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const educationForm = document.getElementById('education-form');
    const addEducationBtn = document.getElementById('add-education-btn');
    const cancelBtn = document.getElementById('cancel-btn');
    const formTitle = document.getElementById('form-title');

    // Initially hide the form
    educationForm.style.display = 'none';

    // Show form when Add New Education button is clicked
    addEducationBtn.addEventListener('click', function() {
        // Reset form for new entry
        document.getElementById('education-id').value = '';
        document.getElementById('school').value = '';
        document.getElementById('program').value = '';
        document.getElementById('start_year').value = '';
        document.getElementById('end_year').value = '';
        document.getElementById('description').value = '';

        formTitle.textContent = 'Add New Educational Background';
        educationForm.style.display = 'block';
    });

    // Hide form when Cancel button is clicked
    cancelBtn.addEventListener('click', function() {
        educationForm.style.display = 'none';
    });

    // Function to edit education entry
    window.editEducation = function(id) {
        // Find the education item
        const educationItem = document.querySelector(`.education-item:has(button[onclick="editEducation(${id})"])`);

        if (educationItem) {
            const schoolName = educationItem.querySelector('.school-name').textContent;
            const program = educationItem.querySelector('h4') ? educationItem.querySelector('h4').textContent : '';

            // Parse date string
            const dateText = educationItem.querySelector('.education-date').textContent.trim();
            const dates = dateText.split(' - ');
            const startYear = dates[0].trim();
            const endYear = dates[1].trim() === 'Present' ? '' : dates[1].trim();

            // Get description
            const description = educationItem.querySelector('p:last-child').textContent;

            // Fill the form
            document.getElementById('education-id').value = id;
            document.getElementById('school').value = schoolName;
            document.getElementById('program').value = program;
            document.getElementById('start_year').value = startYear;
            document.getElementById('end_year').value = endYear;
            document.getElementById('description').value = description;

            formTitle.textContent = 'Edit Educational Background';
            educationForm.style.display = 'block';
        }
    };
});
</script>

<?php
$conn->close();
include 'db/footer.php';
?>