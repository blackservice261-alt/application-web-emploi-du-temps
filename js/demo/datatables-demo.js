// Call the dataTables jQuery plugin
$(document).ready(function() {
  $('#dataTable').DataTable({
    searching: false, // Désactive la barre de recherche
    language: {
      processing: "Traitement en cours...",
      search: "Rechercher:",
      lengthMenu: "Afficher _MENU_ éléments par page",
      info: "Affichage de _START_ à _END_ sur _TOTAL_ éléments",
      infoEmpty: "Affichage de 0 à 0 sur 0 éléments",
      infoFiltered: "(filtré de _MAX_ éléments au total)",
      loadingRecords: "Chargement...",
      zeroRecords: "Aucun élément correspondant trouvé",
      emptyTable: "Aucune donnée disponible dans le tableau",
      paginate: {
        first: "Premier",
        previous: "Précédent",
        next: "Suivant",
        last: "Dernier"
      }
    }
  });
});
