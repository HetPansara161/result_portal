<?php 
    include 'headerfooter.php';
	displayHeader('Contact');
?>
<link rel="stylesheet" href="contact.css">
<div class="container">
    <div class="card">
        <h2>Contact</h2>
        <form class="form-row">
            <input class="input" placeholder="Your name">
            <input class="input" placeholder="Email">
            <textarea class="input" placeholder="Message">
            </textarea>
            <div>
                <button class="button">Send</button>
            </div>
        </form>
    </div>
</div>
<?php displayFooter(); ?>