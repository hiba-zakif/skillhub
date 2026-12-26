<?php
require_once './config/formations.php';
require_once './config/select_formateur.php';
require_once './config/select_categories.php';

//     foreach ($stmt as $ligne) {
//         echo "<pre>";
//         print_r($ligne);
//         echo "</pre>";
// }
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SkillHub | Gestion des formations</title>

    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet"
      href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <link rel="stylesheet" href="css/style.css">
</head>

<body class="bg-slate-50 text-slate-800">

<div class="flex min-h-screen">
    <!-- SIDEBAR -->
    <aside id="sidebar"
      class="sidebar bg-white w-64 border-r border-slate-200 fixed md:static inset-y-0 left-0 z-40">

        <div class="p-6 border-b border-slate-100">
            <h1 class="text-2xl font-bold text-indigo-600">
                <i class="fa-solid fa-graduation-cap mr-2"></i>
                SkillHub
            </h1>
            <p class="text-xs text-slate-400 mt-1">Learning Management</p>
        </div>

        <nav class="p-4 space-y-2">

            <p class="text-xs font-semibold text-slate-400 uppercase mb-3">
                Menu principal
            </p>

            <button 
              class="dashboard nav-link active">
                <i class="fa-solid fa-chart-pie w-5"></i>
                Dashboard
            </button>

            <button class="formations nav-link">
                <i class="fa-solid fa-book-open w-5"></i>
                Formations
            </button>

            <button class="formateurs nav-link">
                <i class="fa-solid fa-book-open w-5"></i>
                Formateurs
            </button>

            <button class="categories nav-link">
                <i class="fa-solid fa-book-open w-5"></i>
                Categories
            </button>

            <button class="nav-link">
                <i class="fa-solid fa-plus w-5"></i>
                Ajouter une formation
            </button>

        </nav>

        <div class="absolute bottom-0 p-5 w-full border-t border-slate-100">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-full bg-indigo-100
                  text-indigo-600 flex items-center justify-center font-bold">
                    SH
                </div>
                <div>
                    <p class="font-semibold text-sm">Administrateur</p>
                    <p class="text-xs text-slate-400">Gestionnaire</p>
                </div>
            </div>
        </div>
    </aside>

    <!-- MAIN CONTENT -->
    <main class="flex-1 min-w-0">

        <!-- HEADER -->
        <header class="bg-white border-b border-slate-200
          px-5 md:px-8 py-4 flex justify-between items-center">

            <div class="flex items-center gap-3">
                <button onclick="toggleSidebar()"
                  class="md:hidden text-xl text-slate-600">
                    <i class="fa-solid fa-bars"></i>
                </button>

                <div>
                    <h2 class="font-bold text-lg" id="pageTitle">
                        Dashboard
                    </h2>
                    <p class="text-xs text-slate-400">
                        Bienvenue sur votre espace SkillHub
                    </p>
                </div>
            </div>

            <div class="flex items-center gap-3">
                <span class="hidden sm:block text-sm text-slate-500">
                    Gestion des formations
                </span>
                <div class="w-10 h-10 rounded-full bg-indigo-600
                  text-white flex items-center justify-center">
                    <i class="fa-solid fa-user"></i>
                </div>
            </div>
        </header>

        <div class="p-5 md:p-8">

            <!-- ALERT -->
            <div id="alertBox" class="hidden mb-5 p-4 rounded-xl text-sm"></div>

            <!-- DASHBOARD -->
            <section id="dashboard" >

                <div class="mb-7">
                    <h2 class="text-2xl font-bold">Vue d'ensemble</h2>
                    <p class="text-slate-500 text-sm mt-1">
                        Voici un aperçu de votre catalogue.
                    </p>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-5">

                    <div class="stat-card">
                        <div class="flex justify-between">
                            <p class="text-sm text-slate-500">Total formations</p>
                            <i class="fa-solid fa-book text-indigo-600"></i>
                        </div>
                        <h3 id="totalFormations" class="text-3xl font-bold mt-4">0</h3>
                        <p class="text-xs text-slate-400 mt-2">Formations enregistrées</p>
                    </div>

                    <div class="stat-card">
                        <div class="flex justify-between">
                            <p class="text-sm text-slate-500">Disponibles</p>
                            <i class="fa-solid fa-circle-check text-green-500"></i>
                        </div>
                        <h3 id="availableFormations" class="text-3xl font-bold mt-4">0</h3>
                        <p class="text-xs text-slate-400 mt-2">Formations ouvertes</p>
                    </div>

                    <div class="stat-card">
                        <div class="flex justify-between">
                            <p class="text-sm text-slate-500">Prix moyen</p>
                            <i class="fa-solid fa-money-bill text-amber-500"></i>
                        </div>
                        <h3 id="averagePrice" class="text-3xl font-bold mt-4">0 DH</h3>
                        <p class="text-xs text-slate-400 mt-2">Prix moyen des formations</p>
                    </div>

                    <div class="stat-card">
                        <div class="flex justify-between">
                            <p class="text-sm text-slate-500">Places totales</p>
                            <i class="fa-solid fa-users text-blue-500"></i>
                        </div>
                        <h3 id="totalPlaces" class="text-3xl font-bold mt-4">0</h3>
                        <p class="text-xs text-slate-400 mt-2">Places disponibles</p>
                    </div>

                </div>

                <div class="mt-9 flex justify-between items-center">
                    <div>
                        <h3 class="text-xl font-bold">Dernières formations</h3>
                        <p class="text-sm text-slate-500">Votre catalogue récent</p>
                    </div>
                    <button onclick="showSection('formations')"
                      class="text-indigo-600 text-sm font-semibold">
                        Voir tout <i class="fa-solid fa-arrow-right ml-1"></i>
                    </button>
                </div>

                <div id="recentFormations"
                  class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-5 mt-5">
                </div>

            </section>

            <!-- FORMATIONS -->
            <section id="formations" class="hidden">

                <div class="flex flex-col md:flex-row justify-between
                  md:items-center gap-4 mb-7">

                    <div>
                        <h2 class="text-2xl font-bold">Catalogue des formations</h2>
                        <p class="text-sm text-slate-500 mt-1">
                            Gérez toutes vos formations.
                        </p>
                    </div>

                    <button onclick="openForm()"
                      class="bg-indigo-600 hover:bg-indigo-700
                      text-white px-5 py-3 rounded-xl font-semibold">
                        <i class="fa-solid fa-plus mr-2"></i>
                        Nouvelle formation
                    </button>
                </div>

                <!-- SEARCH AND FILTERS -->
                <div class="bg-white p-4 rounded-2xl border border-slate-200
                  flex flex-col lg:flex-row gap-3 mb-6">

                    <div class="relative flex-1">
                        <i class="fa-solid fa-search absolute left-4 top-4
                          text-slate-400"></i>
                        <input id="searchInput" type="search"
                          placeholder="Rechercher une formation..."
                          class="input-field pl-11">
                    </div>

                    <select id="categoryFilter" class="input-field lg:w-48">
                        <option value="">Toutes les catégories</option>
                        <option>Développement Web</option>
                        <option>Design</option>
                        <option>Marketing Digital</option>
                        <option>Data</option>
                        <option>Management</option>
                    </select>

                    <select id="levelFilter" class="input-field lg:w-40">
                        <option value="">Tous les niveaux</option>
                        <option>Débutant</option>
                        <option>Intermédiaire</option>
                        <option>Avancé</option>
                    </select>

                    <select id="statusFilter" class="input-field lg:w-40">
                        <option value="">Tous les statuts</option>
                        <option>Disponible</option>
                        <option>Complet</option>
                        <option>Annulé</option>
                    </select>

                </div>

                <div class="flex justify-between items-center mb-4">
                    <p class="text-sm text-slate-500">
                        <span id="formationCount">0</span> formations trouvées
                    </p>
                </div>

                <div id="formationList" class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-5">  
                    <?php
                         foreach ($stmt as $ligne) {
                             echo "
                                <div class='bg-white rounded-xl border border-slate-200 overflow-hidden hover:shadow-lg hover:border-indigo-200 transition duration-300 group'>

                                    <!-- Image -->
                                    <div class='relative h-36 overflow-hidden'>
                                        <img src= '".$ligne["img_url"]."'
                                            alt='Formation'
                                            class='w-full h-full object-cover group-hover:scale-105
                                                    transition duration-500'>

                                        <span class='absolute top-2 right-2 bg-green-100 text-green-700
                                                    text-[10px] font-semibold px-2.5 py-1 rounded-full'>
                                            ".$ligne["statut"]."
                                        </span>

                                        <span class='absolute bottom-2 left-2 bg-indigo-600 text-white
                                                    text-[10px] px-2.5 py-1 rounded-md'>
                                            ".$ligne["nom_categories"]."
                                        </span>
                                    </div>

                                    <!-- Content -->
                                    <div class='p-4'>

                                        <h3 class='text-base font-bold text-slate-800 line-clamp-1'>
                                           ".$ligne["intitule"]."
                                        </h3>

                                        <p class='text-xs text-slate-500 mt-1.5 line-clamp-2'>
                                            ".$ligne["description"]."
                                        </p>

                                        <!-- Trainer -->
                                        <div class='flex items-center gap-2 mt-3 text-xs text-slate-500'>
                                            <i class='fa-solid fa-user-tie text-indigo-500'></i>
                                            <span>".$ligne["nom_formateur"]."</span>
                                        </div>

                                        <!-- Compact information -->
                                        <div class='grid grid-cols-2 gap-x-3 gap-y-2 mt-4'>

                                            <div class='flex items-center gap-2 text-xs'>
                                                <i class='fa-solid fa-signal text-indigo-500'></i>
                                                <span class='text-slate-600'>".$ligne["niveau"]."</span>
                                            </div>

                                            <div class='flex items-center gap-2 text-xs'>
                                                <i class='fa-regular fa-clock text-indigo-500'></i>
                                                <span class='text-slate-600'>".$ligne["duree_heure"]." heures</span>
                                            </div>

                                            <div class='flex items-center gap-2 text-xs'>
                                                <i class='fa-solid fa-users text-indigo-500'></i>
                                                <span class='text-slate-600'>".$ligne["nbr_place"]." places</span>
                                            </div>

                                            <div class='flex items-center gap-2 text-xs'>
                                                <i class='fa-regular fa-calendar text-indigo-500'></i>
                                                <span class='text-slate-600'>".$ligne["date_debut"]."</span>
                                            </div>

                                        </div>

                                        <!-- Price and actions -->
                                        <div class='flex justify-between items-center mt-4 pt-3
                                                    border-t border-slate-100'>

                                            <div>
                                                <p class='text-[10px] text-slate-400'>Prix formation</p>
                                                <h3 class='text-xl font-bold text-indigo-600'>
                                                    ".$ligne["prix"]." <span class='text-xs'>DH</span>
                                                </h3>
                                            </div>

                                            <div class='flex gap-1.5'>

                                                <button
                                                    title='Voir détails'
                                                    class='w-8 h-8 rounded-lg bg-blue-50 text-blue-600
                                                        hover:bg-blue-100 text-xs'>
                                                    <i class='fa-solid fa-eye'></i>
                                                </button>

                                                <button title='Modifier' onclick='openForm(".$ligne["id"].")' class='w-8 h-8 rounded-lg bg-amber-50 text-amber-600 hover:bg-amber-100 text-xs'>
                                                        <i class='fa-solid fa-pen'></i>
                                                    </button>

                                                <form action='./config/delete_formation.php' method='POST' onsubmit=\"return confirm('Voulez-vous vraiment supprimer cette formation ?');\" >
                                                     <input type='hidden' name='id' value='".$ligne["id"]."'>
                                                     <button
                                                        title='Supprimer'
                                                        class='w-8 h-8 rounded-lg bg-red-50 text-red-600
                                                            hover:bg-red-100 text-xs'>
                                                        <i class='fa-solid fa-trash'></i>
                                                    </button>
                                                </form>

                                                

                                            </div>

                                        </div>

                                    </div>
                                </div> ";
                             }
                        
                    ?>
                </div>

            </section>

        </div>
    </main>
</div>

<!-- FORM MODAL -->
<dialog id="formModal" class="modal hidden ">

    <div class="modal-content max-w-3xl">

        <div class="flex justify-between items-center mb-6">
            <div>
                <h2 id="formTitle" class="text-xl font-bold">
                    Ajouter une formation
                </h2>
                <p class="text-sm text-slate-500">
                    Remplissez les informations ci-dessous.
                </p>
            </div>

            <button onclick="closeForm()" class="text-slate-400 text-xl">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>

        <form id="formationForm" action="./config/ajout_formation.php" method="POST" onsubmit="return validateForm()">

            <input type="hidden" id="formation_editId">

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

                <div class="md:col-span-2">
                    <label class="form-label">Intitulé *</label>
                    <input id="title" name="title" class="input-field"
                      placeholder="Ex: Développement Web Full Stack" required>
                </div>

                <div class="md:col-span-2">
                    <label class="form-label">Description *</label>
                    <textarea id="description" name="description" rows="3"
                      class="input-field"
                      placeholder="Description de la formation..." required></textarea>
                </div>

                <div>
                    <label class="form-label">Catégorie *</label>
                    <select id="category" name="category" class="input-field" required>
                        <option value="">Choisir une catégorie</option>
                        <?php
                            foreach($categories as $categorie){
                                echo "  <option value='".$categorie["id"]."'> ".$categorie["nom"]."</option> ";
                            }
                        ?>
                    </select>
                </div>

                <div>
                    <label class="form-label">Formateur *</label>
                      <select name="trainer" id="trainer" class="input-field" required>
                        <option value="">Nom du formateur</option>
                        <?php
                            foreach($formateurs as $formateur){
                                echo "  <option value='".$formateur["id"]."'> ".$formateur["nom"]."</option> ";
                            }
                        ?>
                      </select>
                </div>

                <div>
                    <label class="form-label">Niveau *</label>
                    <select id="level" name="level" class="input-field" required>
                        <option value="">Choisir un niveau</option>
                        <option>Débutant</option>
                        <option>Intermédiaire</option>
                        <option>Avancé</option>
                    </select>
                </div>

                <div>
                    <label class="form-label">Durée (heures) *</label>
                    <input id="duration" name="duration" type="number" min="1"
                      class="input-field" placeholder="40" required>
                </div>

                <div>
                    <label class="form-label">Prix (DH) *</label>
                    <input id="price" name="price" type="number" min="0" step="0.01"
                      class="input-field" placeholder="2500" required>
                </div>

                <div>
                    <label class="form-label">Nombre de places *</label>
                    <input id="places" name="places" type="number" min="1"
                      class="input-field" placeholder="20" required>
                </div>

                <div>
                    <label class="form-label">Date de début *</label>
                    <input id="startDate" name="startDate" type="date"
                      class="input-field" required>
                </div>

                <div>
                    <label class="form-label">Statut *</label>
                    <select id="status" name="status" class="input-field" required>
                        <option>Disponible</option>
                        <option>Complet</option>
                        <option>Annulé</option>
                    </select>
                </div>

                <div class="md:col-span-2">
                    <label class="form-label">URL de l'image *</label>
                    <input id="image" name="image" type="url"
                      class="input-field"
                      placeholder="https://example.com/image.jpg" required>
                </div>

            </div>

            <div id="formError"
              class="hidden text-red-600 text-sm mt-4"></div>

            <div class="flex justify-end gap-3 mt-7">
                <button type="button" onclick="closeForm()"
                  class="px-5 py-3 border rounded-xl">
                    Annuler
                </button>

                <button type="submit"
                  class="px-5 py-3 bg-indigo-600 hover:bg-indigo-700
                  text-white rounded-xl font-semibold">
                    Enregistrer
                </button>
            </div>

        </form>
    </div>
</dialog>

<!-- DETAILS MODAL -->
<div id="detailsModal" class="modal hidden">
    <div class="modal-content max-w-xl">
        <div class="flex justify-between mb-4">
            <h2 class="text-xl font-bold">Détails de la formation</h2>
            <button onclick="closeDetails()" class="text-xl text-slate-400">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>
        <div id="detailsContent"></div>
    </div>
</div>

<script src="js/app.js"></script>
</body>
</html>
