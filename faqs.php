<?php
include 'headerfooter.php';
include 'db.php';
if (session_status() === PHP_SESSION_NONE) session_start();

displayHeader("FAQs - Result Portal");
?>
<link rel="stylesheet" href="faqs.css">

<div class="faq-hero fade-in">
  <h1>❓ Frequently Asked Questions</h1>
  <p>Find answers to common questions about using the Result Portal.</p>
</div>

<section class="faq-section fade-in">
  <div class="faq-container">

    <div class="faq-item">
      <button class="faq-question">📚 How do I register as a student?</button>
      <div class="faq-answer">
        <p>Click on the "Register" option in the navigation bar and fill out the registration form with your name, email, roll number, and password.</p>
      </div>
    </div>

    <div class="faq-item">
      <button class="faq-question">🔑 How do I log in to the portal?</button>
      <div class="faq-answer">
        <p>Go to the "Login" page and enter your registered email and password. Admins and students use the same login page but access different dashboards.</p>
      </div>
    </div>

    <div class="faq-item">
      <button class="faq-question">📊 How can I view my exam results?</button>
      <div class="faq-answer">
        <p>After logging in as a student, go to the "View Results" section in your dashboard. You’ll see subject-wise marks, grades, and exam details.</p>
      </div>
    </div>

    <div class="faq-item">
      <button class="faq-question">🧑‍💼 What can the admin do?</button>
      <div class="faq-answer">
        <p>Admins can manage students, subjects, exams, and results. They can add new exams, update student information, and upload marks for each subject.</p>
      </div>
    </div>

    <div class="faq-item">
      <button class="faq-question">📜 Can I change my password?</button>
      <div class="faq-answer">
        <p>Currently, password reset is available through the admin. Contact your institution’s admin to reset your password if you forget it.</p>
      </div>
    </div>

    <div class="faq-item">
      <button class="faq-question">📞 Who should I contact for help?</button>
      <div class="faq-answer">
        <p>You can reach out via the "Contact" page on the portal, or contact your institution’s admin for technical support.</p>
      </div>
    </div>

  </div>
</section>

<script>
  document.querySelectorAll('.faq-question').forEach(button => {
    button.addEventListener('click', () => {
      button.classList.toggle('active');
      const answer = button.nextElementSibling;
      answer.style.maxHeight = button.classList.contains('active') ? answer.scrollHeight + "px" : null;
    });
  });
</script>

<?php displayFooter(); ?>
