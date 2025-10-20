document.querySelectorAll(".btn-formulaire").forEach(function (button) {
  button.addEventListener("click", function () {
    const id = this.id;
    console.log(id);

    if (id == "creaUser") {
      const formulaire = document.querySelector(".formulaire");
      formulaire.innerHTML = `
        <form class="formNewUser" method="POST">
          <input type="text" class="nouvelleUtilisateur" name="nouvelleUtilisateur" placeholder="Utilisateur"><br><br>
          <input type="password" class="MDPUtilisateur" name="MDPUtilisateur" placeholder="Mot de passe"><br><br>
          <input type="submit" value="creation Utilisateur" class="creationUtilisateur">
        </form><br>`;

      const form = document.querySelector(".formNewUser"); // met dans une variable tout le formulaire
      form.addEventListener("submit", async (event) => {
        // évenement bouton submit
        event.preventDefault(); // empêche le rechargement de la page

        const formData = new FormData(form); //récup toute les données du formulaire
        const response = await fetch("Utilisateur/ajoutUtilisateur.php", {
          method: "POST",
          body: formData,
        });
        const message = await response.text(); // lire la réponse en texte
        alert(message); // affiche le message envoyé par PHP
      });
    }

    if (id == "modifUser") {
      const affichageUser = document.querySelector(".formulaire");
      affichageUser.innerHTML = `En développement `;
    }
  });
});
