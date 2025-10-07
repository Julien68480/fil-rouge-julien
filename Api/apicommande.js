const reponse = await fetch("Api/fetch_commande.php");
const commande = await reponse.json(); //converti la  'réponse' en JS

// let clients;

document.querySelectorAll(".btn-commande").forEach(function (button) {
  //forEach permet de parcouris toute les classes btn via la class
  button.addEventListener("click", function () {
    // éxécution au click
    let id = this.id;
    // this permet de pointé vers l'objet de l'évenement click donc btn
    const listecommande = document.querySelector(`#listecommande-${id}`);
    listecommande.innerHTML = "";
    //permet de vidé la balise div listeClient lors du click (évite d'afficher plusieurs fois les commandes)
    let uneCommande = false;
    for (let i = 0; i < commande.length; i++) {
      const com = commande[i];

      if (com.client == id) {
        const listeCommande = document.createElement("ul");

        listeCommande.classList.add("listeCommande");
        listecommande.appendChild(listeCommande);
        // const client = document.createElement("li");
        // client.innerText = com.client;0
        // listeCommande.appendChild(client);

        const enseigne = document.createElement("img");
        enseigne.src = com.enseigne;
        listeCommande.appendChild(enseigne);

        const datecommande = document.createElement("li");
        datecommande.innerText =
          "Date de commande: " + com.date + " \n Liste commande:"; //rajoute la date de commande et prèpare la liste de commande
        listeCommande.appendChild(datecommande);

        const productsCommande = "";
        for (let j = 0; j < com.products.length; j++) {
          const products = document.createElement("li");
          products.innerText = com.products[j];
          listeCommande.appendChild(products);
        }

        const dateDeLivraison = document.createElement("li");
        dateDeLivraison.innerText = "Date de livraison: " + com.dateDeLivraison;
        listeCommande.appendChild(dateDeLivraison);

        const payement = document.createElement("li");
        payement.innerText = "Moyen de paiement: " + com.payement;
        listeCommande.appendChild(payement);
        (uneCommande = true);
      }
    }
    if (uneCommande == false) {
      const listeCommande = document.createElement("ul");
      listeCommande.classList.add("listeCommande");
      listecommande.appendChild(listeCommande);
      const pasDeCommande = document.createElement("li");
      pasDeCommande.innerText = "Ce client n'a pas de commande";
      listeCommande.appendChild(pasDeCommande);
    }
  });
});





