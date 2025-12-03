
<?php
$contactsFile = 'contacts.json';
$erreurs = [];

if($_SERVER['REQUEST_METHOD'] == 'POST'){
  $nom = trim(filter_input(INPUT_POST, 'nom', FILTER_SANITIZE_SPECIAL_CHARS));
  if(empty($nom)){
    $erreurs['erreurNom'] = 'il faut entrer un nom';
  }
  $email = trim($_POST['email']);
  if(!filter_var($email, FILTER_VALIDATE_EMAIL)){
    $erreurs['erreurEmail'] = 'Email invalid';
  }
  $message = trim($_POST['message']);
  if(empty($message)){
    $erreurs['erreurMessage'] = 'il faut entrer un message';
  }

if(count($erreurs) === 0){

  $done = 'Contact ajouté avec succès';

  $contacts = file_exists($contactsFile) ? json_decode(file_get_contents($contactsFile)) : [];


  $contacts[] = [
    'nom' => $nom,
    'email' => $email,
    'message' => $message
  ];

  file_put_contents($contactsFile, json_encode($contacts, JSON_PRETTY_PRINT));
}
}
?>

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
