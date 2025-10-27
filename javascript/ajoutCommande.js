const formulaire = document.querySelector("#commande")
formulaire.addEventListener('submit', function(event) {
    event.preventDefault();

    // const quantites = formulaire.querySelectorAll('input[type="text"]');
    const quantites = document.querySelector("#commande").querySelectorAll('produit').values;

    console.log(quantites);
})