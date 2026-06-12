<nav class="FlexCenter">
    <h1>Annuaire</h1>
    <p>
        <strong><?= $nombreContacts ?></strong>
        <span>contacts</span>
    </p>
    <div class="specialPosition FlexCenter2">
        <button id="buttonAddNAV">
            <i class="fa-solid fa-plus"></i>
            <span>Ajouter</span>
        </button>
        <button id="buttonsearchNAV">
            <i class="fa-solid fa-magnifying-glass"></i>
            <span>Rechercher</span>
        </button>
        <button id="buttonFilterNAV">
            <i class="fa-solid fa-filter"></i>
            <span>Filtrer (date)</span>
        </button>
    </div>
    <?php include 'views/footer.html' ?>
</nav>