document.getElementById('mon-boutonActua').addEventListener('click', function() {
    fetch('BaseDeDonne/baseDeDonne.php', { //fetch permet d'exectuer la page sans l'affiché 
        method: 'POST'
    })
    .then(response => {
        if (!response.ok) {
            throw new Error('Erreur HTTP : ' + response.status);
        }
        return response.text();
    })
    .then(data => {
        console.log('Succès :', data);
        alert('base de données actualisée !');
        location.reload() //permet de recharger la page
    })
    .catch(error => {
        console.error('Erreur :', error);
        alert('Échec de l’actualisation de la base de données.');
    });
});