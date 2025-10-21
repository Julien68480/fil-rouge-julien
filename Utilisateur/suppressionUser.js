document.querySelectorAll(".supUser").forEach(function (button) {
  //forEach permet de parcouris toute les classes
  button.addEventListener("click", async function () {
    // éxécution au click
    let id = this.id;
    const parentDiv = button.closest(".listeAdmin");
    //permet de sélectionner la div qui sera supprimer
    if (!confirm("Voules-vous vraiment supprimer cet utilisateur?")) return;
    //permet d'ouvrir une alert pour confirmer la suppresion sinon stop le code js
    try {
      const response = await fetch("Utilisateur/suppressionUser.php", {
        method: "POST",
        headers: {
          "Content-Type": "application/x-www-form-urlencoded",// précise le type de contenue ici POST
        },
        body: "id=" + id,
      });

      const result = await response.json();
      console.log(result);
      if (result.status === "success") {
        // Suppression du DOM sans rafraîchir
        parentDiv.remove();
      } else {
        alert("Erreur lors de la suppression.");
      }
    } catch (error) {
      console.error("Erreur fetch:", error);
    }
  });
});
