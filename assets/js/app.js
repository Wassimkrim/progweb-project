$(function () {
    function charger(page) {
        $.getJSON("ajax/recherche.php", {
            q: $("#recherche").val(),
            categorie: $("#categorie").val(),
            dispo: $("#dispo").val(),
            page: page
        }, function (data) {
            $("#resultats").empty();
            $("#pages").empty();
            $.each(data.livres, function (i, l) {
                let carte = $("<div>", { class: "carte" });
                if (l.couverture) {
                    carte.append($("<img>", { src: "assets/uploads/" + l.couverture }));
                }
                carte.append($("<h3>").append($("<a>", { href: "livre.php?id=" + l.id, text: l.titre })));
                carte.append($("<p>", { text: l.auteur }));
                carte.append($("<p>", { text: l.categorie }));
                carte.append($("<p>", { text: l.nb_disponibles > 0 ? "Disponible" : "Indisponible" }));
                $("#resultats").append(carte);
            });
            for (let i = 1; i <= data.pages; i++) {
                $("#pages").append($("<button>", { text: i }));
            }
        });
    }

    if ($("#resultats").length) {
        charger(1);
        $("#recherche").on("input", function () { charger(1); });
        $("#categorie, #dispo").on("change", function () { charger(1); });
        $("#pages").on("click", "button", function () { charger($(this).text()); });
    }

    $("#email, #matricule").on("change", function () {
        $.getJSON("../ajax/verifier.php", { champ: this.id, valeur: $(this).val() }, function (data) {
            $("#erreur").text(data.pris ? "E-mail ou matricule déjà utilisé." : "");
        });
    });

    $("#inscription").on("submit", function (e) {
        let vide = $(this).find("input").filter(function () {
            return $(this).val().trim() === "";
        });
        if (vide.length) {
            e.preventDefault();
            $("#erreur").text("Remplissez tous les champs.");
            return;
        }
        if ($("#mdp").val().length < 6 || $("#mdp").val() !== $("#confirmation").val()) {
            e.preventDefault();
            $("#erreur").text("Mot de passe : 6 caractères minimum et identique à la confirmation.");
        }
    });

    $("#reserver").on("click", function () {
        $.post("ajax/reserver.php", { livre_id: $(this).data("id") }, function (data) {
            $("#message").text(data.message);
        });
    });

    $(".supprimer").on("click", function () {
        let bouton = $(this);
        if (confirm("Supprimer ce livre ?")) {
            $.post("../ajax/supprimer_livre.php", { id: bouton.data("id") }, function (data) {
                if (data.ok) {
                    bouton.closest("tr").remove();
                } else {
                    alert(data.message);
                }
            });
        }
    });

    $("#contact").on("submit", function (e) {
        e.preventDefault();
        let vide = $(this).find("input, textarea").filter(function () {
            return $(this).val().trim() === "";
        });
        if (vide.length) {
            $("#message").text("Remplissez tous les champs.");
            return;
        }
        $.post("ajax/contact.php", $(this).serialize(), function (data) {
            $("#message").text(data.message);
        });
    });
});
