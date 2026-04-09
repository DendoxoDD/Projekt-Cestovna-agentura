<?php
$pageTitle = "Contact";
$activePage = "contact";

$name = "";
$phone = "";
$email = "";
$message = "";
$successMessage = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name = trim($_POST["name"] ?? "");
    $phone = trim($_POST["phone"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $message = trim($_POST["message"] ?? "");

    $successMessage = "Formulár bol odoslaný úspešne.";
}

include 'partials/header.php';
?>

<div class="contact_section layout_padding">
   <div class="container">
      <h1 class="contact_taital">Request A Call Back</h1>

      <?php if (!empty($successMessage)): ?>
         <div style="background:#d4edda; color:#155724; padding:15px; margin-bottom:20px; border-radius:5px;">
            <?php echo htmlspecialchars($successMessage); ?>
         </div>

         <div style="background:#f8f9fa; padding:15px; margin-bottom:20px; border-radius:5px;">
            <h3>Prijaté údaje:</h3>
            <p><strong>Meno:</strong> <?php echo htmlspecialchars($name); ?></p>
            <p><strong>Telefón:</strong> <?php echo htmlspecialchars($phone); ?></p>
            <p><strong>Email:</strong> <?php echo htmlspecialchars($email); ?></p>
            <p><strong>Správa:</strong> <?php echo nl2br(htmlspecialchars($message)); ?></p>
         </div>
      <?php endif; ?>

      <div class="email_text">
         <form method="POST" action="contact.php">
            <div class="form-group">
               <input type="text" class="email-bt" placeholder="Name" name="name" value="<?php echo htmlspecialchars($name); ?>" required>
            </div>
            <div class="form-group">
               <input type="text" class="email-bt" placeholder="Phone Number" name="phone" value="<?php echo htmlspecialchars($phone); ?>" required>
            </div>
            <div class="form-group">
               <input type="email" class="email-bt" placeholder="Email" name="email" value="<?php echo htmlspecialchars($email); ?>" required>
            </div>
            <div class="form-group">
               <textarea class="massage-bt" placeholder="Message" rows="5" name="message" required><?php echo htmlspecialchars($message); ?></textarea>
            </div>
            <div class="send_btn">
               <button type="submit" style="border:none; background:none; color:inherit; cursor:pointer;">SEND</button>
            </div>
         </form>
      </div>
   </div>
</div>

<?php include 'partials/footer.php'; ?>