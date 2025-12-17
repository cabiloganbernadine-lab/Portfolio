<?php
include 'db/db_conn.php';
include 'db/header.php';

// Process form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Check if we're deleting a skill
    if (isset($_POST['delete_id'])) {
        $delete_id = $conn->real_escape_string($_POST['delete_id']);
        $sql = "DELETE FROM skills WHERE id = $delete_id";

        if ($conn->query($sql) === TRUE) {
            // Redirect to prevent form resubmission with success parameter
            header("Location: skills.php?success=1");
            exit();
        } else {
            // Redirect with error parameter
            header("Location: skills.php?error=1&msg=" . urlencode($conn->error));
            exit();
        }
    } else {
        // Adding or updating a skill
        $skill_name = $conn->real_escape_string($_POST['skill_name']);
        $proficiency = $conn->real_escape_string($_POST['proficiency']);
        $category = !empty($_POST['category']) ? $conn->real_escape_string($_POST['category']) : NULL;
        $id = isset($_POST['id']) ? $conn->real_escape_string($_POST['id']) : null;

        if ($id) {
            // Update existing record
            $sql = "UPDATE skills SET
                    skill_name = '$skill_name',
                    proficiency = '$proficiency',
                    category = '$category'
                    WHERE id = $id";
        } else {
            // Insert new record
            $sql = "INSERT INTO skills (skill_name, proficiency, category)
                    VALUES ('$skill_name', '$proficiency', '$category')";
        }

        if ($conn->query($sql) === TRUE) {
            // Redirect to prevent form resubmission with success parameter
            header("Location: skills.php?success=1");
            exit();
        } else {
            // Redirect with error parameter
            header("Location: skills.php?error=1&msg=" . urlencode($conn->error));
            exit();
        }
    }
}

// Get skills data
$sql = "SELECT * FROM skills ORDER BY id DESC";
$result = $conn->query($sql);
?>

<h2 class="section-title">Skills</h2>

<div class="skills-container">
    <?php if ($result->num_rows > 0): ?>
        <?php while($row = $result->fetch_assoc()): ?>
            <div class="skill-item">
                <h3><?php echo htmlspecialchars($row['skill_name']); ?></h3>
                <p><?php echo htmlspecialchars($row['category']); ?></p>
                <div class="skill-level">
                    <div class="skill-progress <?php echo strtolower($row['proficiency']); ?>"></div>
                </div>
                <p style="text-align: right; margin-top: 5px;"><?php echo htmlspecialchars($row['proficiency']); ?></p>

                <form action="skills.php" method="post" style="margin-top: 10px;">
                    <input type="hidden" name="delete_id" value="<?php echo $row['id']; ?>">
                    <button type="submit" class="btn" style="background-color: #dc3545; font-size: 12px; padding: 5px 10px;">Delete</button>
                </form>
            </div>
        <?php endwhile; ?>
    <?php else: ?>
        <p>No skills information available.</p>
    <?php endif; ?>
</div>

<button id="skills-edit-btn" class="btn">Add Skill</button>

<div id="skills-form" class="form-container">
    <h3>Add New Skill</h3>
    <form action="skills.php" method="post">
        <div class="form-group">
            <label for="skill_name">Skill Name</label>
            <input type="text" id="skill_name" name="skill_name" class="form-control" required>
        </div>

        <div class="form-group">
            <label for="proficiency">Proficiency</label>
            <select id="proficiency" name="proficiency" class="form-control" required>
                <option value="Beginner">Beginner</option>
                <option value="Intermediate">Intermediate</option>
                <option value="Advanced">Advanced</option>
                <option value="Expert">Expert</option>
            </select>
        </div>

        <div class="form-group">
            <label for="category">Category</label>
            <input type="text" id="category" name="category" class="form-control">
        </div>

        <button type="submit" class="btn">Save</button>
    </form>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const skillsForm = document.getElementById('skills-form');
    const addSkillBtn = document.getElementById('skills-edit-btn');

    // Initially hide the form
    skillsForm.style.display = 'none';

    // Show form when Add Skill button is clicked
    addSkillBtn.addEventListener('click', function() {
        // Reset form for new entry
        document.getElementById('skill_name').value = '';
        document.getElementById('proficiency').value = 'Beginner';
        document.getElementById('category').value = '';

        skillsForm.style.display = 'block';
    });

    // Add a cancel button to the form
    const form = skillsForm.querySelector('form');
    const submitBtn = form.querySelector('button[type="submit"]');

    const cancelBtn = document.createElement('button');
    cancelBtn.type = 'button';
    cancelBtn.className = 'btn btn-secondary';
    cancelBtn.textContent = 'Cancel';
    cancelBtn.style.marginLeft = '10px';

    submitBtn.parentNode.insertBefore(cancelBtn, submitBtn.nextSibling);

    // Hide form when Cancel button is clicked
    cancelBtn.addEventListener('click', function() {
        skillsForm.style.display = 'none';
    });
});
</script>

<?php
$conn->close();
include 'db/footer.php';
?>