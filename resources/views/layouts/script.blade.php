   <script src="{{asset('assets/js/vendor-all.min.js')}}"></script>
    <script src="{{asset('assets/js/plugins/bootstrap.min.js')}}"></script>
    <script src="{{asset('assets/js/pcoded.min.js')}}"></script>

<!-- Apex Chart -->
<script src="{{asset('assets/js/plugins/apexcharts.min.js')}}"></script>


<!-- custom-chart js -->
<script src="{{asset('assets/js/pages/dashboard-main.js')}}"></script>

   {{-- les nouveau script que vient d'ajouter --}}

   <script src="{{asset('https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js')}}"></script>
<script src="{{asset('https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.min.js')}}"></script>

<!-- select2 -->
<script src="{{asset('https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js')}}"></script>

<!-- Chart.js -->
<script src="{{asset('assets/plugins/Chart.js/Chart.min.js')}}"></script>

<!-- Simplebar -->
<script src="{{asset('assets/plugins/simplebar/js/simplebar.js')}}"></script>

<!-- Autres scripts personnalisés -->
<script src="{{asset('assets/js/sidebar-menu.js')}}"></script>
<script src="{{asset('assets/js/app-script.js')}}"></script>
<script src="{{asset('assets/js/jquery.loading-indicator.js')}}"></script>

{{-- nouveau truc --}}

  <!-- Bootstrap core JavaScript-->
  <script src="{{asset('assets/js/jquery.min.js')}}"></script>
  <script src="{{asset('assets/js/popper.min.js')}}"></script>
  <script src="{{asset('assets/js/bootstrap.min.js')}}"></script>
   <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
  <!-- Index js -->
  <script src="{{asset('assets/js/index.js')}}"></script>
<script>
  $(document).ready(function () {
    $('.selectpicker').selectpicker();
  });

</script>
<!-- Script d'initialisation -->
<script>
    $(document).ready(function () {
        $('#permissionsTable').DataTable({
            "pageLength": 10,
            "lengthMenu": [5, 10, 25, 50, 100],
            "language": {
                "search": "Rechercher :",
                "lengthMenu": "Afficher _MENU_ entrées",
                "info": "Affichage de _START_ à _END_ sur _TOTAL_ entrées",
                "paginate": {
                    "next": "Suivant",
                    "previous": "Précédent"
                },
                "zeroRecords": "Aucun résultat trouvé",
                "infoEmpty": "Aucune donnée disponible",
                "infoFiltered": "(filtré à partir de _MAX_ entrées totales)"
            }
        });

        toggleButtonsBasedOnSelect();

        setTimeout(() => {
            ['success-message', 'error-message', 'custom-error-message'].forEach(id => {
                const el = document.getElementById(id);
                if (el) el.style.display = 'none';
            });
        }, 5000);
    });
</script>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const btnManual = document.getElementById('btn_manual');
        const btnSelect = document.getElementById('btn_select');
        const manualFields = document.getElementById('manual_fields');
        const vehiculeSelect = document.getElementById('vehicule_select_container');

        if (btnManual && btnSelect && manualFields && vehiculeSelect) {
            btnManual.addEventListener('click', function () {
                manualFields.style.display = 'block';
                vehiculeSelect.style.display = 'none';
                btnManual.classList.add('d-none');
                btnSelect.classList.remove('d-none');
            });

            btnSelect.addEventListener('click', function () {
                manualFields.style.display = 'none';
                vehiculeSelect.style.display = 'block';
                btnManual.classList.remove('d-none');
                btnSelect.classList.add('d-none');
            });
        }
    });
</script>

<script>
  document.addEventListener('DOMContentLoaded', function () {
    const toggle = document.querySelector('[data-bs-toggle="collapse"][href="#autoMenu"]');
    const icon = toggle.querySelector('.rotate-icon');
    const target = document.querySelector('#autoMenu');

    target.addEventListener('show.bs.collapse', () => {
      icon.classList.add('rotate');
    });

    target.addEventListener('hide.bs.collapse', () => {
      icon.classList.remove('rotate');
    });
  });
</script>

<script>
  document.addEventListener('DOMContentLoaded', function () {
    const autoToggle = document.querySelector('[href="#autoMenu"]');
    const autoMenu = document.getElementById('autoMenu');
    const subMenus = autoMenu.querySelectorAll('.collapse');

    autoToggle.addEventListener('click', function () {
      const isExpanded = autoToggle.getAttribute('aria-expanded') === 'true';

      if (isExpanded) {
        // S’il est déjà ouvert, on le referme + tous les sous-menus
        const bsCollapse = bootstrap.Collapse.getInstance(autoMenu);
        if (bsCollapse) bsCollapse.hide();

        subMenus.forEach(menu => {
          const subInstance = bootstrap.Collapse.getInstance(menu);
          if (subInstance) subInstance.hide();
        });
      }
    });
  });
</script>

<script>
document.addEventListener('DOMContentLoaded', function() {
    function setupAutoClose(element, duration = 7000) {
        if (!element) return;

        // Ajouter un bouton de fermeture
        const closeBtn = document.createElement('button');
        closeBtn.className = 'close-alert';
        closeBtn.innerHTML = '&times;';
        closeBtn.addEventListener('click', () => hideWithFade(element));
        element.classList.add('alert-auto-close');
        element.appendChild(closeBtn);

        // Fermeture automatique
        setTimeout(() => hideWithFade(element), duration);
    }

    function hideWithFade(element) {
        element.style.transition = 'opacity 1s ease-out';
        element.style.opacity = '0';
        setTimeout(() => element.remove(), 1000);
    }

    setupAutoClose(document.getElementById('success-message'));
    setupAutoClose(document.getElementById('error-message'));
    setupAutoClose(document.getElementById('custom-error-message'));
});
</script>


<script>
document.addEventListener('DOMContentLoaded', function() {
    // Compteur pour créer des IDs uniques
    let vehiculeCounter = 0;

    // Fonction pour initialiser les selects
    function initSelectPicker(element) {
        $(element).find('select').selectpicker({
            liveSearch: true,
            style: 'btn-light',
            size: 5
        });
    }

    // Ajouter un véhicule
    document.querySelector('.btn-add-vehicule').addEventListener('click', function() {
        const container = document.getElementById('vehicules-container');
        const template = document.getElementById('vehicule-template');

        // Cloner le template
        const newRow = template.cloneNode(true);
        newRow.classList.remove('d-none');
        newRow.removeAttribute('id');

        // Générer un ID unique pour le nouveau select
        const newId = 'vehicule-select-' + (++vehiculeCounter);
        const select = newRow.querySelector('select');
        select.setAttribute('id', newId);

        // Ajouter au container
        container.appendChild(newRow);

        // Dans la fonction initSelectPicker
        function initSelectPicker(element) {
            const select = $(element).find('select');
            select.selectpicker({
                liveSearch: true,
                style: 'btn-light',
                size: 5
            }).on('changed.bs.select', function() {
                // Vérifier les doublons
                const selectedId = $(this).val();
                if (selectedId) {
                    $('select[name^="vehicules_id"]').not(this).each(function() {
                        if ($(this).val() === selectedId) {
                            alert('Ce véhicule est déjà sélectionné');
                            $(this).selectpicker('val', '');
                        }
                    });
                }
            });
        }

        // Focus sur le nouveau select
        setTimeout(() => {
            $('#' + newId).selectpicker('focus');
        }, 100);
    });

    // Supprimer un véhicule (délégué)
    document.getElementById('vehicules-container').addEventListener('click', function(e) {
        if (e.target.closest('.btn-remove-vehicule')) {
            const row = e.target.closest('.vehicule-row');
            // Détruire proprement le selectpicker avant suppression
            $(row).find('select').selectpicker('destroy');
            row.remove();
        }
    });

    // Initialiser les selects existants au chargement
    document.querySelectorAll('.vehicule-row').forEach(row => {
        initSelectPicker(row);
    });
});
</script>


<script>
    let index = 1;

    document.addEventListener('click', function(e) {
        // Ajout de ligne
        if (e.target.classList.contains('btn-add')) {
            e.preventDefault();

            const container = document.getElementById('designations-container');
            const newRow = document.createElement('div');
            newRow.className = 'form-row align-items-end designation-row';
            newRow.innerHTML = `
                <div class="form-group col-md-4">
                    <input type="text" name="designations[${index}][designation]" class="form-control" placeholder="Entrer la désignation">
                </div>
                <div class="form-group col-md-3">
                    <input type="text" name="designations[${index}][quantite]" class="form-control" placeholder="Quantité">
                </div>
                <div class="form-group col-md-3">
                    <input type="text" name="designations[${index}][prix_unit]" class="form-control" placeholder="Prix unitaire">
                </div>
                <div class="form-group col-md-2">
                    <button type="button" class="btn btn-danger btn-block btn-remove">-</button>
                </div>
            `;
            container.appendChild(newRow);
            index++;
        }

        // Suppression de ligne
        if (e.target.classList.contains('btn-remove')) {
            e.preventDefault();
            e.target.closest('.designation-row').remove();
        }
    });
</script>

