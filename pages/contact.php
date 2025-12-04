<?php include 'contactValidation.php'; ?>

<section class="container mx-auto py-16">
  <h1 class="<?php echo $done ? 'text-green-400 font-bold p-[15px] mb-[5px] border' : ''?>" ><?php echo $done ?? '' ?></h1>
  <h2 class="text-3xl font-bold mb-6 text-center">Contactez-nous</h2>
  <form method="POST" class="max-w-xl mx-auto bg-white p-8 shadow-md rounded-lg space-y-4">
    <input type="text" <?php if(isset($erreurs['erreurNom'])) echo 'autofocus' ?> placeholder="Votre nom" class="w-full border px-4 py-2 rounded-lg" name="nom" required>
    <h6 class="text-red-500"><?php echo $erreurs['erreurNom'] ?? ''; ?></h6>
    <input type="email" placeholder="Votre email" class="w-full border px-4 py-2 rounded-lg" name="email" required>
    <h6 class="text-red-500"><?php echo $erreurs['erreurEmail'] ?? ''; ?></h6>
    <textarea placeholder="Votre message" class="w-full border px-4 py-2 rounded-lg" name="message" required></textarea>
    <h6 class="text-red-500"><?php echo $erreurs['erreurMessage'] ?? ''; ?></h6>
    <button class="w-full bg-blue-600 text-white py-2 rounded-lg hover:bg-blue-700">Envoyer</button>
  </form>
</section>