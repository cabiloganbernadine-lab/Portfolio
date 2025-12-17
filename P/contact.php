<?php include 'db/header.php'; ?>

<h2 class="section-title">Contact Me</h2>

<?php
// Display success or error message if set
if (isset($_GET['status'])) {
    if ($_GET['status'] == 'success') {
        echo '<div class="alert alert-success">Your message has been sent successfully!</div>';
    } elseif ($_GET['status'] == 'error') {
        $errorMessage = isset($_GET['message']) ? htmlspecialchars($_GET['message']) : 'An error occurred while sending your message.';
        echo '<div class="alert alert-error">' . $errorMessage . '</div>';
    }
}
?>

<div class="contact-form-container">
    <form id="contact-form" action="proccess_con.php" method="post">
        <div class="form-group">
            <input type="text" id="name" name="name" class="form-control" placeholder="Your Name" required>
        </div>

        <div class="form-group">
            <input type="email" id="email" name="email" class="form-control" placeholder="Your Email" required>
        </div>

        <div class="form-group">
            <textarea id="message" name="message" class="form-control" rows="6" placeholder="Your Message" required></textarea>
        </div>

        <div class="form-group">
            <button type="submit" class="btn btn-submit">Send Message</button>
        </div>
    </form>
</div>

<?php include 'db/footer.php'; ?>