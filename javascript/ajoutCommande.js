const formulaire = document.querySelector("#commande");
formulaire.addEventListener("submit", async function (event) {
  event.preventDefault();

  const params = new URLSearchParams(window.location.search);
  const idClient = params.get("id_client");
  console.log("id_client =", idClient);

  const produitsSelectionnes = Array.from(
    formulaire.querySelectorAll('input[name="produit"]:checked')
  );

  if (produitsSelectionnes.length === 0) {
    alert("Veuillez sélectionner au moins un produit");
    return;
  }

  const payement = formulaire.querySelector("#payement").value;
  const enseigne = formulaire.querySelector("#enseigne").value;

  const produit = produitsSelectionnes.map((input) => {
    const libelle = input.closest("tr").querySelector("td").textContent.trim();
    return {
      produitId: input.value,
      libelle,
    };
  });
  console.log(produit);
  try {
    const response = await fetch("Api/APIajoutcommande.php", {
      method: "POST",
      headers: {
        "Content-Type": "application/json",
      },
      body: JSON.stringify({
        produit: produit,
        payement: payement,
        enseigne: enseigne,
        idClient: idClient,
      }),
    });

    const resultat = await response.json();

    if (resultat.success) {
      alert(resultat.message + "\nID commande : " + resultat.id_commande);
    } else {
      alert("Erreur : " + (resultat.error || "Une erreur est survenue."));
    }
  } catch (error) {
    alert("Erreur lors de l'envoi de la commande : " + error.message);
  }
});