<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Middleware\ForcePasswordChange;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\Admin\RoleController;
use App\Http\Controllers\Admin\TypeController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\GradeController;
use App\Http\Controllers\Admin\IndexController;
use App\Http\Controllers\Admin\PermiController;
use App\Http\Controllers\Admin\MarqueController;
use App\Http\Controllers\Admin\ModeleController;
use App\Http\Controllers\Admin\ProfilController;
use App\Http\Controllers\Admin\MessageController;
use App\Http\Controllers\Admin\ServiceController;
use App\Http\Controllers\Auth\PasswordController;
use App\Http\Controllers\Admin\ActivityController;
use App\Http\Controllers\Admin\InitialeController;
use App\Http\Controllers\Admin\TypeArmeController;
use App\Http\Controllers\Admin\TypeInfoController;
use App\Http\Controllers\Admin\TypeTransmissionController;
use App\Http\Controllers\Admin\CategorieController;
use App\Http\Controllers\Utilisateur\BonController;
use App\Http\Controllers\Admin\MarquearmeController;
use App\Http\Controllers\Admin\PermissionController;
use App\Http\Controllers\Utilisateur\ArmeController;
use App\Http\Controllers\Admin\CalibrearmeController;
use App\Http\Controllers\Utilisateur\BesoinController;
use App\Http\Controllers\Utilisateur\ChargeurController;
use App\Http\Controllers\Utilisateur\MunitionController;
use App\Http\Controllers\Utilisateur\VehiculeController;
use App\Http\Controllers\utilisateur\AffectarmeController;
use App\Http\Controllers\Utilisateur\ConducteurController;
use App\Http\Controllers\Utilisateur\AffectationController;
use App\Http\Controllers\Utilisateur\MaintenanceController;
use App\Http\Controllers\Utilisateur\InformatiqueController;
use App\Http\Controllers\Utilisateur\MunitionCompteController;
use App\Http\Controllers\utilisateur\EtatbesoinArmemaController;
use App\Http\Controllers\utilisateur\SuiviMaintenanceController;
use App\Http\Controllers\Utilisateur\MaterielspecifiqueController;
use App\Http\Controllers\utilisateur\ApprovisionChargeurController;
use App\Http\Controllers\utilisateur\ApprovisionMunitionController;
use App\Http\Controllers\Utilisateur\BonArmemaController;
use App\Http\Controllers\Utilisateur\AccessoireController;
use App\Http\Controllers\Utilisateur\ApprovisionAccessoireController;
use App\Http\Controllers\Admin\CategorieMunitionController;
use App\Http\Controllers\Admin\CallibreCatController;
use App\Http\Controllers\PanneController;
use App\Http\Controllers\BesoinCasernementController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return view('auth.login');
});

// Route::get('/dashboard', function () {
//     return view('layouts.dashboard.dashboard');
// })->middleware(['auth'])->name('dashboard');

Route::get('/dashboard', [DashboardController::class, 'dashboard'])
    ->middleware(['auth'])
    ->name('dashboard');

// Routes pour la clôture d'année (réservées à la trésorerie)
Route::middleware(['auth', 'can:Acceuil Trésorié'])->prefix('tresorerie')->name('cloture-annee.')->group(function() {
    Route::get('/cloture-annee', [\App\Http\Controllers\ClotureAnneeController::class, 'index'])->name('index');
    Route::get('/cloture-annee/create', [\App\Http\Controllers\ClotureAnneeController::class, 'create'])->name('create');
    Route::post('/cloture-annee', [\App\Http\Controllers\ClotureAnneeController::class, 'store'])->name('store');
    Route::get('/cloture-annee/{id}', [\App\Http\Controllers\ClotureAnneeController::class, 'show'])->name('show');
    Route::get('/cloture-annee-suivi', [\App\Http\Controllers\ClotureAnneeController::class, 'suivi'])->name('suivi');
    Route::get('/cloture-annee/{id}/export-pdf', [\App\Http\Controllers\ClotureAnneeController::class, 'exportPdf'])->name('export-pdf');
});

Route::middleware(['auth', 'web'])->group(function () {
    // Route accessible même avec mot de passe par défaut
    Route::get('/password/change', [PasswordController::class, 'showChangeForm'])
         ->name('password.change')
         ->withoutMiddleware([ForcePasswordChange::class]);

    Route::post('/password/change', [PasswordController::class, 'updatePassword'])
         ->name('password.update');
});
// Route::middleware(['auth', 'role:admin'])->name('admin.')->prefix('admin')->group(function(){
Route::middleware(['auth', 'throttle:60,1'])->group(function () {
    Route::get('messages/unread-count', [MessageController::class, 'unreadCount'])->name('messages.unread-count');
    Route::resource('messages', MessageController::class)->only([
        'index', 'create', 'store', 'show', 'destroy'
    ]);
});
Route::middleware(['auth'])->name('admin.')->prefix('admin')->group(function(){
    Route::get('/historique-activites', [ActivityController::class, 'index'])->name('activities.index');
    Route::get('/',[IndexController::class, 'index'])->name('index');
    Route::resource('/roles',RoleController::class);
    Route::post('/roles/{role}/permissions',[RoleController::class, 'givePermission'])->name('roles.permissions');
    Route::delete('/roles/{role}/permissions/{permission}',[RoleController::class, 'revokePermission'])->name('roles.permissions.revoke');
    Route::resource('/permissions',PermissionController::class);
    Route::post('/permissions/{permission}/roles',[PermissionController::class, 'assignRole'])->name('permissions.roles');
    Route::delete('/permissions/{permission}/roles/{role}',[PermissionController::class, 'removeRole'])->name('permissions.roles.remove');
    Route::get('/users',[UserController::class, 'index'])->name('users.index');
       });


 // Controller pour gerer les categories arme
    Route::middleware(['auth', 'can:Gerer categories'])->name('admin.')->prefix('admin')->group(function() {
    Route::middleware(['can:créer categories'])->group(function() {
    Route::get('/categories/create',[CategorieController::class, 'create'])->name('categories.create');
    Route::post('/categories/store',[CategorieController::class, 'store'])->name('categories.store');
    });
    Route::middleware(['can:modifier categories'])->group(function() {
    Route::get('/categories/index',[CategorieController::class, 'index'])->name('categories.index');
    Route::get('/categories/{categorie}/edit',[CategorieController::class, 'edit'])->name('categories.edit');
    Route::put('/categories/{id}/update', [CategorieController::class, 'update'])->name('categories.update');
    });
    Route::middleware(['can:supprimer categories'])->group(function() {
    Route::delete('/categories/{categorie}',[CategorieController::class, 'destroy'])->name('categories.destroy');
    });
    // Routes d'importation Excel pour categories
    Route::middleware(['can:créer categories'])->group(function() {
        Route::get('/categories/import', [CategorieController::class, 'showImportForm'])->name('categories.import.form');
        Route::post('/categories/import', [CategorieController::class, 'import'])->name('categories.import');
        Route::get('/categories/template', [CategorieController::class, 'downloadTemplate'])->name('categories.template');
    });
    });

    // Controller pour gerer les calibres des armes
    Route::middleware(['auth', 'can:Gerer calibrearmes'])->name('admin.')->prefix('admin')->group(function() {
    Route::middleware(['can:créer calibrearmes'])->group(function() {
    Route::get('/calibrearmes/create',[CalibrearmeController::class, 'create'])->name('calibres.create');
    Route::post('/calibrearmes/store',[CalibrearmeController::class, 'store'])->name('calibres.store');
    });
    Route::middleware(['can:modifier calibrearmes'])->group(function() {
    Route::get('/calibrearmes/index',[CalibrearmeController::class, 'index'])->name('calibres.index');
    Route::get('/calibrearmes/{calibrearme}/edit',[CalibrearmeController::class, 'edit'])->name('calibres.edit');
    Route::put('/calibrearmes/{id}/update', [CalibrearmeController::class, 'update'])->name('calibres.update');
    });
    Route::middleware(['can:supprimer calibrearmes'])->group(function() {
    Route::delete('/calibrearmes/{calibrearme}',[CalibrearmeController::class, 'destroy'])->name('calibres.destroy');
});
    // Routes d'importation Excel pour calibres
    Route::middleware(['can:créer calibrearmes'])->group(function() {
        Route::get('/calibrearmes/import', [CalibrearmeController::class, 'showImportForm'])->name('calibres.import.form');
        Route::post('/calibrearmes/import', [CalibrearmeController::class, 'import'])->name('calibres.import');
        Route::get('/calibrearmes/template', [CalibrearmeController::class, 'downloadTemplate'])->name('calibres.template');
    });
});

// Controller pour gerer les types arme
    Route::middleware(['auth', 'can:Gerer typearmes'])->name('admin.')->prefix('admin')->group(function() {
    Route::middleware(['can:créer typearmes'])->group(function() {
    Route::get('/typearmes/create',[TypeArmeController::class, 'create'])->name('typearmes.create');
    Route::post('/typearmes/store',[TypeArmeController::class, 'store'])->name('typearmes.store');
    });
    Route::middleware(['can:modifier typearmes'])->group(function() {
    Route::get('/typearmes/index',[TypeArmeController::class, 'index'])->name('typearmes.index');
    Route::get('/typearmes/{typearme}/edit',[TypeArmeController::class, 'edit'])->name('typearmes.edit');
    Route::put('/typearmes/{id}/update', [TypeArmeController::class, 'update'])->name('typearmes.update');
    });
    Route::middleware(['can:supprimer typearmes'])->group(function() {
    Route::delete('/typearmes/{typearme}',[TypeArmeController::class, 'destroy'])->name('typearmes.destroy');
    });
    // Routes d'importation Excel pour typearmes
    Route::middleware(['can:créer typearmes'])->group(function() {
        Route::get('/typearmes/import', [TypeArmeController::class, 'showImportForm'])->name('typearmes.import.form');
        Route::post('/typearmes/import', [TypeArmeController::class, 'import'])->name('typearmes.import');
        Route::get('/typearmes/template', [TypeArmeController::class, 'downloadTemplate'])->name('typearmes.template');
    });
    });

    // Controller pour gerer les categories de munitions
    Route::middleware(['auth', 'can:Gerer categories munitions'])->name('admin.')->prefix('admin')->group(function() {
    Route::middleware(['can:créer categories munitions'])->group(function() {
    Route::get('/categorie_munitions/create',[CategorieMunitionController::class, 'create'])->name('categorie_munitions.create');
    Route::post('/categorie_munitions/store',[CategorieMunitionController::class, 'store'])->name('categorie_munitions.store');
    });
    Route::middleware(['can:modifier categories munitions'])->group(function() {
    Route::get('/categorie_munitions/index',[CategorieMunitionController::class, 'index'])->name('categorie_munitions.index');
    Route::get('/categorie_munitions/{categorieMunition}/edit',[CategorieMunitionController::class, 'edit'])->name('categorie_munitions.edit');
    Route::put('/categorie_munitions/{categorieMunition}', [CategorieMunitionController::class, 'update'])->name('categorie_munitions.update');
    Route::get('/categorie_munitions/{categorieMunition}', [CategorieMunitionController::class, 'show'])->name('categorie_munitions.show');
    });
    Route::middleware(['can:supprimer categories munitions'])->group(function() {
    Route::delete('/categorie_munitions/{categorieMunition}',[CategorieMunitionController::class, 'destroy'])->name('categorie_munitions.destroy');
    });
    Route::middleware(['can:action categories munitions'])->group(function() {
    Route::get('/categorie_munitions',[CategorieMunitionController::class, 'index'])->name('categorie_munitions.index');
    });
    // Routes d'importation Excel pour categorie_munitions
    Route::middleware(['can:créer categories munitions'])->group(function() {
        Route::get('/categorie_munitions/import', [CategorieMunitionController::class, 'showImportForm'])->name('categorie_munitions.import.form');
        Route::post('/categorie_munitions/import', [CategorieMunitionController::class, 'import'])->name('categorie_munitions.import');
        Route::get('/categorie_munitions/template', [CategorieMunitionController::class, 'downloadTemplate'])->name('categorie_munitions.template');
    });
    });

    // Controller pour gerer les calibres des categories de munitions
    Route::middleware(['auth', 'can:Gerer calibres categories munitions'])->name('admin.')->prefix('admin')->group(function() {
    Route::middleware(['can:créer calibres categories munitions'])->group(function() {
    Route::get('/callibres_cat/{categorieMunition}/create',[CallibreCatController::class, 'create'])->name('callibres_cat.create');
    Route::post('/callibres_cat/{categorieMunition}/store',[CallibreCatController::class, 'store'])->name('callibres_cat.store');
    });
    Route::middleware(['can:modifier calibres categories munitions'])->group(function() {
    Route::get('/callibres_cat/{categorieMunition}',[CallibreCatController::class, 'index'])->name('callibres_cat.index');
    Route::get('/callibres_cat/{categorieMunition}/{callibreCat}/edit',[CallibreCatController::class, 'edit'])->name('callibres_cat.edit');
    Route::put('/callibres_cat/{categorieMunition}/{callibreCat}', [CallibreCatController::class, 'update'])->name('callibres_cat.update');
    Route::get('/callibres_cat/{categorieMunition}/{callibreCat}', [CallibreCatController::class, 'show'])->name('callibres_cat.show');
    });
    Route::middleware(['can:supprimer calibres categories munitions'])->group(function() {
    Route::delete('/callibres_cat/{categorieMunition}/{callibreCat}',[CallibreCatController::class, 'destroy'])->name('callibres_cat.destroy');
    });
    Route::middleware(['can:action calibres categories munitions'])->group(function() {
    Route::get('/callibres_cat/{categorieMunition}',[CallibreCatController::class, 'index'])->name('callibres_cat.index');
    });
    });

      // Controller pour gerer les marques des armes
    Route::middleware(['auth', 'can:Gerer marquearmes'])->name('admin.')->prefix('admin')->group(function() {
    Route::middleware(['can:créer marquearmes'])->group(function() {
    Route::get('/marquearmes/create',[MarquearmeController::class, 'create'])->name('marquearmes.create');
    Route::post('/marquearmes/store',[MarquearmeController::class, 'store'])->name('marquearmes.store');
    });
    Route::middleware(['can:modifier marquearmes'])->group(function() {
    Route::get('/marquearmes/index',[MarquearmeController::class, 'index'])->name('marquearmes.index');
    Route::get('/marquearmes/{marquearme}/edit',[MarquearmeController::class, 'edit'])->name('marquearmes.edit');
    Route::put('/marquearmes/{id}/update', [MarquearmeController::class, 'update'])->name('marquearmes.update');
    });
    Route::middleware(['can:supprimer marquearmes'])->group(function() {
    Route::delete('/marquearmes/{marquearme}',[MarquearmeController::class, 'destroy'])->name('marquearmes.destroy');
    });
    // Routes d'importation Excel pour marquearmes
    Route::middleware(['can:créer marquearmes'])->group(function() {
        Route::get('/marquearmes/import', [MarquearmeController::class, 'showImportForm'])->name('marquearmes.import.form');
        Route::post('/marquearmes/import', [MarquearmeController::class, 'import'])->name('marquearmes.import');
        Route::get('/marquearmes/template', [MarquearmeController::class, 'downloadTemplate'])->name('marquearmes.template');
    });
    });

    // Controller pour gerer les utilisateur
    Route::middleware(['auth', 'can:Gerer utilisateurs'])->name('admin.')->prefix('admin')->group(function() {
    Route::middleware(['can:créer utilisateurs'])->group(function() {
        Route::get('/users/create',[UserController::class, 'create'])->name('users.create');
        Route::post('/users/store',[UserController::class, 'store'])->name('users.store');
        });
        Route::middleware(['can:modifier utilisateurs'])->group(function() {
            Route::get('/users/{id}/edit',[UserController::class, 'edit'])->name('users.edit');
            Route::put('/users/{id}/update', [UserController::class, 'update'])->name('users.update');
    });
    Route::middleware(['can:active utilisateurs'])->group(function() {
        Route::patch('/admin/users/{user}/toggle-statut', [UserController::class, 'toggleStatut'])->name('users.toggleStatut');
    });
    Route::middleware(['can:Assigne rôles'])->group(function() {
    Route::get('/users/{user}',[UserController::class, 'show'])->name('users.show');
    Route::delete('/users/{user}',[UserController::class, 'destroy'])->name('users.destroy');
    Route::post('/users/{user}/roles',[UserController::class, 'assignRole'])->name('users.roles');
    Route::delete('/users/{user}/roles{role}',[UserController::class, 'removeRole'])->name('users.roles.remove');
    Route::post('/users/{user}/permissions',[UserController::class, 'givePermission'])->name('users.permissions');
    Route::delete('/users/{user}/permissions{permission}',[UserController::class, 'revokePermission'])->name('users.permissions.revoke');

    Route::delete('/admin/users/{user}/permissions/multiple-revoke', [UserController::class, 'revokeMultiplePermissions'])
    ->name('users.permissions.revokeMultiple');
    });
    });


Route::middleware(['auth'])->name('admin.')->prefix('admin')->group(function(){
            //Controller pour gerer les profiles des utilisateurs
    Route::get('/profiles/create',[ProfilController::class, 'create'])->name('profil.create');
    Route::put('/profil/update', [UserController::class, 'updateProfile'])->name('user.updateProfile');
    Route::post('/passworde/update', [UserController::class, 'updatPassword'])->name('passwords.update');
    Route::get('/users/{id}/show1', [UserController::class ,'showUser'])->name('users1.show');
});

        // Controller pour gerer les service
    Route::middleware(['auth', 'can:Gerer services'])->name('admin.')->prefix('admin')->group(function() {
    Route::middleware(['can:créer services'])->group(function() {
    Route::get('/services/create',[ServiceController::class, 'create'])->name('services.create');
    Route::post('/services/store',[ServiceController::class, 'store'])->name('services.store');
    });
    Route::middleware(['can:modifier services'])->group(function() {
    Route::get('/services/index',[ServiceController::class, 'index'])->name('services.index');
    Route::get('/services/{service}/edit',[ServiceController::class, 'edit'])->name('services.edit');
    Route::put('/services/{id}/update', [ServiceController::class, 'update'])->name('services.update');
    });
    Route::middleware(['can:supprimer services'])->group(function() {
    Route::delete('/services/{service}',[ServiceController::class, 'destroy'])->name('services.destroy');
    });
    // Routes d'importation Excel pour services
    Route::middleware(['can:créer services'])->group(function() {
        Route::get('/services/import', [ServiceController::class, 'showImportForm'])->name('services.import.form');
        Route::post('/services/import', [ServiceController::class, 'import'])->name('services.import');
        Route::get('/services/template', [ServiceController::class, 'downloadTemplate'])->name('services.template');
    });
    });

        // Controller pour gerer les type de vehicule
    Route::middleware(['auth', 'can:Gerer types'])->name('admin.')->prefix('admin')->group(function() {
    Route::middleware(['can:créer types'])->group(function() {
    Route::get('/types/create',[TypeController::class, 'create'])->name('types.create');
    Route::post('/types/store',[TypeController::class, 'store'])->name('types.store');
    });
    Route::middleware(['can:modifier types'])->group(function() {
    Route::get('/types/index',[TypeController::class, 'index'])->name('types.index');
    Route::get('/types/{type}/edit',[TypeController::class, 'edit'])->name('types.edit');
    Route::put('/types/{id}/update', [TypeController::class, 'update'])->name('types.update');
    });
    Route::middleware(['can:supprimer types'])->group(function() {
    Route::delete('/types/{type}',[TypeController::class, 'destroy'])->name('types.destroy');
    });
    // Routes d'importation Excel pour types
    Route::middleware(['can:créer types'])->group(function() {
        Route::get('/types/import', [TypeController::class, 'showImportForm'])->name('types.import.form');
        Route::post('/types/import', [TypeController::class, 'import'])->name('types.import');
        Route::get('/types/template', [TypeController::class, 'downloadTemplate'])->name('types.template');
    });
    });

        // Controller pour gerer les marques de vehicules
    Route::middleware(['auth', 'can:Gerer marques'])->name('admin.')->prefix('admin')->group(function() {
    Route::middleware(['can:créer marques'])->group(function() {
    Route::get('/marques/create',[MarqueController::class, 'create'])->name('marques.create');
    Route::post('/marques/store',[MarqueController::class, 'store'])->name('marques.store');
    });
    Route::middleware(['can:modifier marques'])->group(function() {
    Route::get('/marques/index',[MarqueController::class, 'index'])->name('marques.index');
    Route::get('/marques/{marque}/edit',[MarqueController::class, 'edit'])->name('marques.edit');
    Route::put('/marques/{id}/update', [MarqueController::class, 'update'])->name('marques.update');
    });
    Route::middleware(['can:supprimer marques'])->group(function() {
    Route::delete('/marques/{marque}',[MarqueController::class, 'destroy'])->name('marques.destroy');
    });
    // Routes d'importation Excel pour marques
    Route::middleware(['can:créer marques'])->group(function() {
        Route::get('/marques/import', [MarqueController::class, 'showImportForm'])->name('marques.import.form');
        Route::post('/marques/import', [MarqueController::class, 'import'])->name('marques.import');
        Route::get('/marques/template', [MarqueController::class, 'downloadTemplate'])->name('marques.template');
    });
    });

        // Controller pour gerer les model de vehicules
    Route::middleware(['auth', 'can:Gerer modeles'])->name('admin.')->prefix('admin')->group(function() {
    Route::middleware(['can:créer modeles'])->group(function() {
    Route::get('/modeles/create',[ModeleController::class, 'create'])->name('modeles.create');
    Route::post('/modeles/store',[ModeleController::class, 'store'])->name('modeles.store');
    });
    Route::middleware(['can:modifier modeles'])->group(function() {
    Route::get('/modeles/index',[ModeleController::class, 'index'])->name('modeles.index');
    Route::get('/modeles/{modele}/edit',[ModeleController::class, 'edit'])->name('modeles.edit');
    Route::put('/modeles/{id}/update', [ModeleController::class, 'update'])->name('modeles.update');
    });
    Route::middleware(['can:supprimer modeles'])->group(function() {
    Route::delete('/modeles/{modele}',[ModeleController::class, 'destroy'])->name('modeles.destroy');
    });
    // Routes d'importation Excel pour modeles
    Route::middleware(['can:créer modeles'])->group(function() {
        Route::get('/modeles/import', [ModeleController::class, 'showImportForm'])->name('modeles.import.form');
        Route::post('/modeles/import', [ModeleController::class, 'import'])->name('modeles.import');
        Route::get('/modeles/template', [ModeleController::class, 'downloadTemplate'])->name('modeles.template');
    });
    });
        // Controller pour gerer les grades
    Route::middleware(['auth', 'can:Gerer grades'])->name('admin.')->prefix('admin')->group(function() {
    Route::middleware(['can:créer grades'])->group(function() {
    Route::get('/grades/create',[GradeController::class, 'create'])->name('grades.create');
    Route::post('/grades/store',[GradeController::class, 'store'])->name('grades.store');
    });
    Route::middleware(['can:modifier grades'])->group(function() {
    Route::get('/grades/index',[GradeController::class, 'index'])->name('grades.index');
    Route::get('/grades/{grade}/edit',[GradeController::class, 'edit'])->name('grades.edit');
    Route::put('/grades/{id}/update', [GradeController::class, 'update'])->name('grades.update');
    });
    Route::middleware(['can:supprimer grades'])->group(function() {
    Route::delete('/grades/{grade}',[GradeController::class, 'destroy'])->name('grades.destroy');
    });
    // Routes d'importation Excel pour grades
    Route::middleware(['can:créer grades'])->group(function() {
        Route::get('/grades/import', [GradeController::class, 'showImportForm'])->name('grades.import.form');
        Route::post('/grades/import', [GradeController::class, 'import'])->name('grades.import');
        Route::get('/grades/template', [GradeController::class, 'downloadTemplate'])->name('grades.template');
    });
    });

        // Controller pour gerer les permis conduire
    Route::middleware(['auth', 'can:Gerer permis'])->name('admin.')->prefix('admin')->group(function() {
    Route::middleware(['can:créer permis'])->group(function() {
    Route::get('/permis/create',[PermiController::class, 'create'])->name('permis.create');
    Route::post('/permis/store',[PermiController::class, 'store'])->name('permis.store');
    });
    Route::middleware(['can:modifier permis'])->group(function() {
    Route::get('/permis/index',[PermiController::class, 'index'])->name('permis.index');
    Route::get('/permis/{permi}/edit',[PermiController::class, 'edit'])->name('permis.edit');
    Route::put('/permis/{id}/update', [PermiController::class, 'update'])->name('permis.update');
    });
    Route::middleware(['can:supprimer permis'])->group(function() {
    Route::delete('/permis/{permi}',[PermiController::class, 'destroy'])->name('permis.destroy');
    });
    // Routes d'importation Excel pour permis
    Route::middleware(['can:créer permis'])->group(function() {
        Route::get('/permis/import', [PermiController::class, 'showImportForm'])->name('permis.import.form');
        Route::post('/permis/import', [PermiController::class, 'import'])->name('permis.import');
        Route::get('/permis/template', [PermiController::class, 'downloadTemplate'])->name('permis.template');
    });
    });
        // Controller pour gerer les types Materiel Informatique
    Route::middleware(['auth', 'can:Gerer types informatique'])->name('admin.')->prefix('admin')->group(function() {
    Route::middleware(['can:créer types informatique'])->group(function() {
    Route::get('/typeinfos/create',[TypeInfoController::class, 'create'])->name('typeinfos.create');
    Route::post('/typeinfos/store',[TypeInfoController::class, 'store'])->name('typeinfos.store');
    });
    Route::middleware(['can:modifier types informatique'])->group(function() {
    Route::get('/typeinfos/index',[TypeInfoController::class, 'index'])->name('typeinfos.index');
    Route::get('/typeinfos/{typeinfo}/edit',[TypeInfoController::class, 'edit'])->name('typeinfos.edit');
    Route::put('/typeinfos/{id}/update', [TypeInfoController::class, 'update'])->name('typeinfos.update');
    });
    Route::middleware(['can:supprimer types informatique'])->group(function() {
    Route::delete('/typeinfos/{typeinfo}',[TypeInfoController::class, 'destroy'])->name('typeinfos.destroy');
    });
    // Routes d'importation Excel pour typeinfos
    Route::middleware(['can:créer types informatique'])->group(function() {
        Route::get('/typeinfos/import', [TypeInfoController::class, 'showImportForm'])->name('typeinfos.import.form');
        Route::post('/typeinfos/import', [TypeInfoController::class, 'import'])->name('typeinfos.import');
        Route::get('/typeinfos/template', [TypeInfoController::class, 'downloadTemplate'])->name('typeinfos.template');
    });
    });

    // Controller pour gerer les types Materiel Transmission
    Route::middleware(['auth', 'can:Gerer types transmission'])->name('admin.')->prefix('admin')->group(function() {
    Route::middleware(['can:créer types transmission'])->group(function() {
    Route::get('/typetransmissions/create',[TypeTransmissionController::class, 'create'])->name('typetransmissions.create');
    Route::post('/typetransmissions/store',[TypeTransmissionController::class, 'store'])->name('typetransmissions.store');
    });
    Route::middleware(['can:modifier types transmission'])->group(function() {
    Route::get('/typetransmissions/index',[TypeTransmissionController::class, 'index'])->name('typetransmissions.index');
    Route::get('/typetransmissions/{typetransmission}/edit',[TypeTransmissionController::class, 'edit'])->name('typetransmissions.edit');
    Route::put('/typetransmissions/{id}/update', [TypeTransmissionController::class, 'update'])->name('typetransmissions.update');
    });
    Route::middleware(['can:supprimer types transmission'])->group(function() {
    Route::delete('/typetransmissions/{typetransmission}',[TypeTransmissionController::class, 'destroy'])->name('typetransmissions.destroy');
    });
    // Routes d'importation Excel pour typetransmissions
    Route::middleware(['can:créer types transmission'])->group(function() {
        Route::get('/typetransmissions/import', [TypeTransmissionController::class, 'showImportForm'])->name('typetransmissions.import.form');
        Route::post('/typetransmissions/import', [TypeTransmissionController::class, 'import'])->name('typetransmissions.import');
        Route::get('/typetransmissions/template', [TypeTransmissionController::class, 'downloadTemplate'])->name('typetransmissions.template');
    });
    });

        // Controller pour gerer les Initiales conduire
    Route::middleware(['auth'])->name('admin.')->prefix('admin')->group(function() {
    Route::get('/initiales/create',[InitialeController::class, 'create'])->name('initiales.create');
    Route::post('/initiales/store',[InitialeController::class, 'store'])->name('initiales.store');
    Route::get('/initiales/index',[InitialeController::class, 'index'])->name('initiales.index');
    Route::get('/initiales/{initiale}/edit',[InitialeController::class, 'edit'])->name('initiales.edit');
    Route::put('/initiales/{id}/update', [InitialeController::class, 'update'])->name('initiales.update');
    Route::get('/initiales/{id}/show', [InitialeController::class ,'show'])->name('initiales.show');
    Route::delete('/initiales/{initiale}',[InitialeController::class, 'destroy'])->name('initiales.destroy');
    // Routes d'importation Excel pour initiales
    Route::get('/initiales/import', [InitialeController::class, 'showImportForm'])->name('initiales.import.form');
    Route::post('/initiales/import', [InitialeController::class, 'import'])->name('initiales.import');
    Route::get('/initiales/template', [InitialeController::class, 'downloadTemplate'])->name('initiales.template');
    });

Route::middleware(['auth'])->name('utilisateur.')->prefix('utilisateur')->group(function(){

    // Controller pour gerer les besoins casernement
    Route::resource('besoins-casernement', BesoinCasernementController::class);
    Route::get('/besoins-casernement/{libelle_etat_id}/print', [BesoinCasernementController::class, 'print'])->name('besoins-casernement.print');

    // Controller pour gerer les vehicules
    Route::get('/vehicules/create',[VehiculeController::class, 'create'])->name('vehicules.create');
    Route::post('/vehicules/store',[VehiculeController::class, 'store'])->name('vehicules.store');
    Route::get('/vehicules/index',[VehiculeController::class, 'index'])->name('vehicules.index');
    Route::get('/vehicules/{vehicule}/edit',[VehiculeController::class, 'edit'])->name('vehicules.edit');
    Route::put('/vehicules/{id}/update', [VehiculeController::class, 'update'])->name('vehicules.update');
    Route::get('/vehicules/{id}/show', [VehiculeController::class ,'show'])->name('vehicules.show');
    Route::delete('/vehicules/{vehicule}',[VehiculeController::class, 'destroy'])->name('vehicules.destroy');
    // Routes pour l'import de vehicules
    Route::get('/vehicules/import', [VehiculeController::class, 'showImportForm'])->name('vehicules.import');
    Route::post('/vehicules/import', [VehiculeController::class, 'importStore'])->name('vehicules.import.store');
    Route::get('/vehicules/import/template', [VehiculeController::class, 'downloadTemplate'])->name('vehicules.import.template');
    // Routes pour l'export de vehicules
    Route::post('/vehicules/export', [VehiculeController::class, 'export'])->name('vehicules.export');

    // Routes pour la recherche avancée du parc auto
    Route::get('/parc-auto/recherche', [\App\Http\Controllers\Utilisateur\RechercheVehiculeController::class, 'index'])->name('parc-auto.recherche');
    Route::post('/parc-auto/recherche', [\App\Http\Controllers\Utilisateur\RechercheVehiculeController::class, 'search'])->name('parc-auto.recherche.search');
    Route::post('/parc-auto/export', [\App\Http\Controllers\Utilisateur\RechercheVehiculeController::class, 'export'])->name('parc-auto.export');

    // Controller pour gerer les Materiels informatiques
    Route::get('/informatiques/create',[InformatiqueController::class, 'create'])->name('informatiques.create');
    Route::post('/informatiques/store',[InformatiqueController::class, 'store'])->name('informatiques.store');
    Route::get('/informatiques/index',[InformatiqueController::class, 'index'])->name('informatiques.index');
    Route::get('/informatiques/{informatique}/edit',[InformatiqueController::class, 'edit'])->name('informatiques.edit');
    Route::put('/informatiques/{id}/update', [InformatiqueController::class, 'update'])->name('informatiques.update');
    Route::get('/informatiques/{id}/show', [InformatiqueController::class ,'show'])->name('informatiques.show');
    Route::delete('/informatiques/{informatique}',[InformatiqueController::class, 'destroy'])->name('informatiques.destroy');

    // Controller pour gérer les caractéristiques des matériels informatiques
    Route::get('/caracteristiques', [\App\Http\Controllers\Utilisateur\CaracteristiqueMaterielController::class, 'index'])->name('caracteristiques.index');
    Route::get('/caracteristiques/create', [\App\Http\Controllers\Utilisateur\CaracteristiqueMaterielController::class, 'create'])->name('caracteristiques.create');
    Route::post('/caracteristiques', [\App\Http\Controllers\Utilisateur\CaracteristiqueMaterielController::class, 'store'])->name('caracteristiques.store');
    Route::get('/caracteristiques/{id}', [\App\Http\Controllers\Utilisateur\CaracteristiqueMaterielController::class, 'show'])->name('caracteristiques.show');
    Route::get('/caracteristiques/{id}/edit', [\App\Http\Controllers\Utilisateur\CaracteristiqueMaterielController::class, 'edit'])->name('caracteristiques.edit');
    Route::put('/caracteristiques/{id}', [\App\Http\Controllers\Utilisateur\CaracteristiqueMaterielController::class, 'update'])->name('caracteristiques.update');
    Route::delete('/caracteristiques/{id}', [\App\Http\Controllers\Utilisateur\CaracteristiqueMaterielController::class, 'destroy'])->name('caracteristiques.destroy');

    // Controller pour gérer les affectations de matériel informatique
    Route::get('/affectation-informatiques', [\App\Http\Controllers\Utilisateur\AffectationInformatiqueController::class, 'index'])->name('affectation-informatiques.index');
    Route::get('/affectation-informatiques/create', [\App\Http\Controllers\Utilisateur\AffectationInformatiqueController::class, 'create'])->name('affectation-informatiques.create');
    Route::post('/affectation-informatiques', [\App\Http\Controllers\Utilisateur\AffectationInformatiqueController::class, 'store'])->name('affectation-informatiques.store');
    Route::get('/affectation-informatiques/{id}', [\App\Http\Controllers\Utilisateur\AffectationInformatiqueController::class, 'show'])->name('affectation-informatiques.show');
    Route::get('/affectation-informatiques/{id}/print', [\App\Http\Controllers\Utilisateur\AffectationInformatiqueController::class, 'print'])->name('affectation-informatiques.print');
    Route::get('/affectation-informatiques/{id}/edit', [\App\Http\Controllers\Utilisateur\AffectationInformatiqueController::class, 'edit'])->name('affectation-informatiques.edit');
    Route::put('/affectation-informatiques/{id}', [\App\Http\Controllers\Utilisateur\AffectationInformatiqueController::class, 'update'])->name('affectation-informatiques.update');
    Route::patch('/affectation-informatiques/{id}/reintegrer', [\App\Http\Controllers\Utilisateur\AffectationInformatiqueController::class, 'reintegrer'])->name('affectation-informatiques.reintegrer');
    Route::delete('/affectation-informatiques/{id}', [\App\Http\Controllers\Utilisateur\AffectationInformatiqueController::class, 'destroy'])->name('affectation-informatiques.destroy');

    // Controller pour gérer les matériels de transmission
    Route::get('/transmissions/create', [\App\Http\Controllers\Utilisateur\TransmissionController::class, 'create'])->name('transmissions.create');
    Route::post('/transmissions/store', [\App\Http\Controllers\Utilisateur\TransmissionController::class, 'store'])->name('transmissions.store');
    Route::get('/transmissions/index', [\App\Http\Controllers\Utilisateur\TransmissionController::class, 'index'])->name('transmissions.index');
    Route::get('/transmissions/{transmission}/edit', [\App\Http\Controllers\Utilisateur\TransmissionController::class, 'edit'])->name('transmissions.edit');
    Route::put('/transmissions/{id}/update', [\App\Http\Controllers\Utilisateur\TransmissionController::class, 'update'])->name('transmissions.update');
    Route::get('/transmissions/{id}/show', [\App\Http\Controllers\Utilisateur\TransmissionController::class, 'show'])->name('transmissions.show');
    Route::delete('/transmissions/{transmission}', [\App\Http\Controllers\Utilisateur\TransmissionController::class, 'destroy'])->name('transmissions.destroy');

    // Controller pour gérer les affectations de transmission
    Route::get('/affectation-transmissions', [\App\Http\Controllers\Utilisateur\AffectationTransmissionController::class, 'index'])->name('affectation-transmissions.index');
    Route::get('/affectation-transmissions/create', [\App\Http\Controllers\Utilisateur\AffectationTransmissionController::class, 'create'])->name('affectation-transmissions.create');
    Route::post('/affectation-transmissions', [\App\Http\Controllers\Utilisateur\AffectationTransmissionController::class, 'store'])->name('affectation-transmissions.store');
    Route::get('/affectation-transmissions/{id}', [\App\Http\Controllers\Utilisateur\AffectationTransmissionController::class, 'show'])->name('affectation-transmissions.show');
    Route::get('/affectation-transmissions/{id}/print', [\App\Http\Controllers\Utilisateur\AffectationTransmissionController::class, 'print'])->name('affectation-transmissions.print');
    Route::get('/affectation-transmissions/{id}/edit', [\App\Http\Controllers\Utilisateur\AffectationTransmissionController::class, 'edit'])->name('affectation-transmissions.edit');
    Route::put('/affectation-transmissions/{id}', [\App\Http\Controllers\Utilisateur\AffectationTransmissionController::class, 'update'])->name('affectation-transmissions.update');
    Route::delete('/affectation-transmissions/{id}', [\App\Http\Controllers\Utilisateur\AffectationTransmissionController::class, 'destroy'])->name('affectation-transmissions.destroy');

    // Controller pour gérer les maintenances informatiques
    Route::get('/maintenance-informatique', [\App\Http\Controllers\Utilisateur\MaintenanceInformatiqueController::class, 'index'])->name('maintenance-informatique.index');
    Route::get('/maintenance-informatique/create', [\App\Http\Controllers\Utilisateur\MaintenanceInformatiqueController::class, 'create'])->name('maintenance-informatique.create');
    Route::post('/maintenance-informatique', [\App\Http\Controllers\Utilisateur\MaintenanceInformatiqueController::class, 'store'])->name('maintenance-informatique.store');
    Route::get('/maintenance-informatique/{id}', [\App\Http\Controllers\Utilisateur\MaintenanceInformatiqueController::class, 'show'])->name('maintenance-informatique.show');
    Route::get('/maintenance-informatique/{id}/edit', [\App\Http\Controllers\Utilisateur\MaintenanceInformatiqueController::class, 'edit'])->name('maintenance-informatique.edit');
    Route::put('/maintenance-informatique/{id}', [\App\Http\Controllers\Utilisateur\MaintenanceInformatiqueController::class, 'update'])->name('maintenance-informatique.update');
    Route::patch('/maintenance-informatique/{id}/statut', [\App\Http\Controllers\Utilisateur\MaintenanceInformatiqueController::class, 'updateStatut'])->name('maintenance-informatique.update-statut');
    Route::delete('/maintenance-informatique/{id}', [\App\Http\Controllers\Utilisateur\MaintenanceInformatiqueController::class, 'destroy'])->name('maintenance-informatique.destroy');

    // Controller pour gérer les maintenances transmissions
    Route::get('/maintenance-transmission', [\App\Http\Controllers\Utilisateur\MaintenanceTransmissionController::class, 'index'])->name('maintenance-transmission.index');
    Route::get('/maintenance-transmission/create', [\App\Http\Controllers\Utilisateur\MaintenanceTransmissionController::class, 'create'])->name('maintenance-transmission.create');
    Route::post('/maintenance-transmission', [\App\Http\Controllers\Utilisateur\MaintenanceTransmissionController::class, 'store'])->name('maintenance-transmission.store');
    Route::get('/maintenance-transmission/{id}', [\App\Http\Controllers\Utilisateur\MaintenanceTransmissionController::class, 'show'])->name('maintenance-transmission.show');
    Route::get('/maintenance-transmission/{id}/edit', [\App\Http\Controllers\Utilisateur\MaintenanceTransmissionController::class, 'edit'])->name('maintenance-transmission.edit');
    Route::put('/maintenance-transmission/{id}', [\App\Http\Controllers\Utilisateur\MaintenanceTransmissionController::class, 'update'])->name('maintenance-transmission.update');
    Route::patch('/maintenance-transmission/{id}/statut', [\App\Http\Controllers\Utilisateur\MaintenanceTransmissionController::class, 'updateStatut'])->name('maintenance-transmission.update-statut');
    Route::delete('/maintenance-transmission/{id}', [\App\Http\Controllers\Utilisateur\MaintenanceTransmissionController::class, 'destroy'])->name('maintenance-transmission.destroy');

        // Controller pour gerer les maintenances
    Route::get('/maintenances/create',[MaintenanceController::class, 'create'])->name('maintenances.create');
    Route::post('/maintenances/store',[MaintenanceController::class, 'store'])->name('maintenances.store');
    Route::get('/maintenances/index',[MaintenanceController::class, 'index'])->name('maintenances.index');
    Route::get('/maintenances/{maintenance}/edit',[MaintenanceController::class, 'edit'])->name('maintenances.edit');
    Route::put('/maintenances/{id}/update', [MaintenanceController::class, 'update'])->name('maintenances.update');
    Route::get('/maintenances/{id}/show', [MaintenanceController::class ,'show'])->name('maintenances.show');
    Route::delete('/maintenances/{maintenance}',[MaintenanceController::class, 'destroy'])->name('maintenances.destroy');

    Route::put('/engins/suite/{id}', [SuiviMaintenanceController::class, 'store'])->name('engins.suite');

        // Controller pour gerer les maintenances d'armes
    Route::get('/maintenance-armes', [\App\Http\Controllers\Utilisateur\MaintenanceArmeController::class, 'index'])->name('maintenance-armes.index');
    Route::get('/maintenance-armes/create', [\App\Http\Controllers\Utilisateur\MaintenanceArmeController::class, 'create'])->name('maintenance-armes.create');
    Route::post('/maintenance-armes', [\App\Http\Controllers\Utilisateur\MaintenanceArmeController::class, 'store'])->name('maintenance-armes.store');
    Route::get('/maintenance-armes/{id}', [\App\Http\Controllers\Utilisateur\MaintenanceArmeController::class, 'show'])->name('maintenance-armes.show');
    Route::get('/maintenance-armes/{id}/edit', [\App\Http\Controllers\Utilisateur\MaintenanceArmeController::class, 'edit'])->name('maintenance-armes.edit');
    Route::put('/maintenance-armes/{id}', [\App\Http\Controllers\Utilisateur\MaintenanceArmeController::class, 'update'])->name('maintenance-armes.update');
    Route::delete('/maintenance-armes/{id}', [\App\Http\Controllers\Utilisateur\MaintenanceArmeController::class, 'destroy'])->name('maintenance-armes.destroy');

        // Controller pour gerer les conducteurs
    Route::get('/conducteurs/create',[ConducteurController::class, 'create'])->name('conducteurs.create');
    Route::post('/conducteurs/store',[ConducteurController::class, 'store'])->name('conducteurs.store');
    Route::get('/conducteurs/index',[ConducteurController::class, 'index'])->name('conducteurs.index');
    Route::get('/conducteurs/{conducteur}/edit',[ConducteurController::class, 'edit'])->name('conducteurs.edit');
    Route::put('/conducteurs/{id}/update', [ConducteurController::class, 'update'])->name('conducteurs.update');
    Route::get('/conducteurs/{id}/show', [ConducteurController::class ,'show'])->name('conducteurs.show');
    Route::delete('/conducteurs/{conducteur}',[ConducteurController::class, 'destroy'])->name('conducteurs.destroy');

    // Routes pour l'import de conducteurs
    Route::get('/conducteurs/import', [ConducteurController::class, 'showImportForm'])->name('conducteurs.import');
    Route::post('/conducteurs/import', [ConducteurController::class, 'importStore'])->name('conducteurs.import.store');
    Route::get('/conducteurs/import/template', [ConducteurController::class, 'downloadTemplate'])->name('conducteurs.import.template');


    // Routes pour l'export de conducteurs
    Route::post('/conducteurs/export', [ConducteurController::class, 'export'])->name('conducteurs.export');
        // Controller pour gerer les affectations
    Route::get('/affectations/create',[AffectationController::class, 'create'])->name('affectations.create');
    Route::post('/affectations/store',[AffectationController::class, 'store'])->name('affectations.store');
    Route::get('/affectations/index',[AffectationController::class, 'index'])->name('affectations.index');
    Route::post('/affectations/export', [AffectationController::class, 'export'])->name('affectations.export');
    Route::get('/affectations/{affectation}/edit',[AffectationController::class, 'edit'])->name('affectations.edit');
    Route::put('/affectations/{id}/update', [AffectationController::class, 'update'])->name('affectations.update');
    Route::get('/affectations/{id}/show', [AffectationController::class ,'show'])->name('affectations.show');
    Route::delete('/affectations/{affectation}',[AffectationController::class, 'destroy'])->name('affectations.destroy');

    Route::post('/affectations/{id}/reintegration', [AffectationController::class, 'reintegration'])->name('affectations.reintegration');

            // Controller pour gerer les Etats de besoin
    Route::get('/besoins/create',[BesoinController::class, 'create'])->name('besoins.create');
    Route::post('/besoins/store',[BesoinController::class, 'store'])->name('besoins.store');
    Route::get('/besoins/index', [BesoinController::class, 'index'])->name('besoins.index');
    Route::get('/besoins/{libelle_etat_id}', [BesoinController::class, 'show'])->name('besoins.show');
    Route::get('/besoins/{libelle_etat_id}/edit', [BesoinController::class, 'edit'])->name('besoins.edit');
    Route::post('/besoins/{libelle_etat_id}/valider', [BesoinController::class, 'valider'])->name('besoins.valider');
    Route::delete('/besoins/{libelle_etat_id}/destroy', [BesoinController::class, 'destroy'])->name('besoins.destroy');
    Route::put('/besoins/{id}', [BesoinController::class, 'update'])->name('besoins.update');
    Route::get('/besoins/print/{libelle_etat_id}', [BesoinController::class, 'print'])->name('besoins.print');
    Route::get('/besoins/imprimer/{libelle_etat_id}', [BesoinController::class, 'imprimer'])->name('besoins.imprimer');
    // Routes pour la gestion des statuts
    Route::patch('/besoins/{libelle_etat_id}/statut', [BesoinController::class, 'updateStatut'])->name('besoins.update-statut');
    Route::post('/besoins/{libelle_etat_id}/rejeter', [BesoinController::class, 'rejeter'])->name('besoins.rejeter');

    // Controller pour gerer les Etats de besoin TRANSMISSION
    Route::get('/besoins-transmissions/create',[\App\Http\Controllers\Utilisateur\BesoinTransmissionController::class, 'create'])->name('besoins-transmissions.create');
    Route::post('/besoins-transmissions/store',[\App\Http\Controllers\Utilisateur\BesoinTransmissionController::class, 'store'])->name('besoins-transmissions.store');
    Route::get('/besoins-transmissions/index', [\App\Http\Controllers\Utilisateur\BesoinTransmissionController::class, 'index'])->name('besoins-transmissions.index');
    Route::get('/besoins-transmissions/{libelle_etat_id}', [\App\Http\Controllers\Utilisateur\BesoinTransmissionController::class, 'show'])->name('besoins-transmissions.show');
    Route::get('/besoins-transmissions/{libelle_etat_id}/edit', [\App\Http\Controllers\Utilisateur\BesoinTransmissionController::class, 'edit'])->name('besoins-transmissions.edit');
    Route::post('/besoins-transmissions/{libelle_etat_id}/valider', [\App\Http\Controllers\Utilisateur\BesoinTransmissionController::class, 'valider'])->name('besoins-transmissions.valider');
    Route::delete('/besoins-transmissions/{libelle_etat_id}/destroy', [\App\Http\Controllers\Utilisateur\BesoinTransmissionController::class, 'destroy'])->name('besoins-transmissions.destroy');
    Route::put('/besoins-transmissions/{id}', [\App\Http\Controllers\Utilisateur\BesoinTransmissionController::class, 'update'])->name('besoins-transmissions.update');
    Route::get('/besoins-transmissions/print/{libelle_etat_id}', [\App\Http\Controllers\Utilisateur\BesoinTransmissionController::class, 'print'])->name('besoins-transmissions.print');
    Route::get('/besoins-transmissions/imprimer/{libelle_etat_id}', [\App\Http\Controllers\Utilisateur\BesoinTransmissionController::class, 'imprimer'])->name('besoins-transmissions.imprimer');
    Route::patch('/besoins-transmissions/{libelle_etat_id}/statut', [\App\Http\Controllers\Utilisateur\BesoinTransmissionController::class, 'updateStatut'])->name('besoins-transmissions.update-statut');
    Route::post('/besoins-transmissions/{libelle_etat_id}/rejeter', [\App\Http\Controllers\Utilisateur\BesoinTransmissionController::class, 'rejeter'])->name('besoins-transmissions.rejeter');

// Controller pour gerer les bons
    Route::get('/bons/create',[BonController::class, 'create'])->name('bons.create');
    Route::post('/bons/store',[BonController::class, 'store'])->name('bons.store');
    Route::get('/bons/index',[BonController::class, 'index'])->name('bons.index');
    Route::get('/bons/{bon}/edit', [BonController::class, 'edit'])->name('bons.edit');
    Route::get('/utilisateur/bons/{id}', [BonController::class, 'show'])->name('bons.show');
    Route::put('/bons/{bon}/update', [BonController::class, 'update'])->name('bons.update');
    Route::patch('/bons/{bon}/update-status', [BonController::class, 'updateStatus'])
     ->name('bons.update-status');
    Route::delete('/bons/{id}/destroy', [BonController::class, 'destroy'])->name('bons.destroy');
    Route::get('/bons/print/{bon}', [BonController::class, 'print'])
         ->name('bons.print');
});

Route::middleware(['auth'])->name('utilisateur.')->prefix('utilisateur')->group(function(){

 // Controller pour gerer les armes
    Route::get('/armes/create',[ArmeController::class, 'create'])->middleware('can:créer Armes')->name('armes.create');
    Route::post('/armes/store',[ArmeController::class, 'store'])->middleware('can:créer Armes')->name('armes.store');
    Route::get('/armes/index',[ArmeController::class, 'index'])->middleware('can:liste Armes')->name('armes.index');
    Route::get('/armes/{arme}/edit',[ArmeController::class, 'edit'])->middleware('can:créer Armes')->name('armes.edit');
    Route::put('/armes/{id}/update', [ArmeController::class, 'update'])->middleware('can:créer Armes')->name('armes.update');
    Route::get('/armes/{id}/show', [ArmeController::class ,'show'])->middleware('can:liste Armes')->name('armes.show');
    Route::delete('/armes/{arme}',[ArmeController::class, 'destroy'])->middleware('can:créer Armes')->name('armes.destroy');
    // Routes pour l'import d'armes
    Route::get('/armes/import', [ArmeController::class, 'showImportForm'])->middleware('can:créer Armes')->name('armes.import');
    Route::post('/armes/import', [ArmeController::class, 'importStore'])->middleware('can:créer Armes')->name('armes.import.store');
    Route::get('/armes/import/template', [ArmeController::class, 'downloadTemplate'])->middleware('can:créer Armes')->name('armes.import.template');
    // Routes pour l'export d'armes
    Route::post('/armes/export', [ArmeController::class, 'export'])->name('armes.export');

    // Routes pour la recherche avancée du parc armement
    Route::get('/parc-armement/recherche', [\App\Http\Controllers\Utilisateur\RechercheArmementController::class, 'index'])->name('parc-armement.recherche');
    Route::post('/parc-armement/recherche', [\App\Http\Controllers\Utilisateur\RechercheArmementController::class, 'search'])->name('parc-armement.recherche.search');
    Route::post('/parc-armement/export', [\App\Http\Controllers\Utilisateur\RechercheArmementController::class, 'export'])->name('parc-armement.export');

    // Controller pour gerer les Accessoires
    Route::get('/accessoires/create',[AccessoireController::class, 'create'])->middleware('can:créer accessoires')->name('accessoires.create');
    Route::post('/accessoires/store',[AccessoireController::class, 'store'])->middleware('can:créer accessoires')->name('accessoires.store');
    Route::get('/accessoires/index',[AccessoireController::class, 'index'])->middleware('can:liste accessoires')->name('accessoires.index');
    Route::get('/accessoires/{accessoire}/edit',[AccessoireController::class, 'edit'])->middleware('can:créer accessoires')->name('accessoires.edit');
    Route::put('/accessoires/{accessoire}', [AccessoireController::class, 'update'])->middleware('can:créer accessoires')->name('accessoires.update');
    Route::get('/accessoires/{accessoire}', [AccessoireController::class ,'show'])->middleware('can:liste accessoires')->name('accessoires.show');
    Route::delete('/accessoires/{accessoire}',[AccessoireController::class, 'destroy'])->middleware('can:créer accessoires')->name('accessoires.destroy');

    // Routes pour l'approvisionnement d'accessoires
    Route::get('accessoires/approvisionner/create', [ApprovisionAccessoireController::class, 'create'])->middleware('can:Approvisionement Accessoires')->name('accessoires.approve');
    Route::post('accessoires/store/approvisionner', [ApprovisionAccessoireController::class, 'store'])->middleware('can:Approvisionement Accessoires')->name('accessoires.approvisionner.store');
    Route::delete('utilisateur/approvision-accessoires/{approvisionAccessoire}', [ApprovisionAccessoireController::class, 'destroy'])->middleware('can:Approvisionement Accessoires')->name('accessoires.approvisionner.destroy');
    Route::get('utilisateur/approvision-accessoires/{approvisionAccessoire}/edit', [ApprovisionAccessoireController::class, 'edit'])->middleware('can:Approvisionement Accessoires')->name('accessoires.approvisionner.edit');
    Route::put('utilisateur/approvision-accessoires/{approvisionAccessoire}', [ApprovisionAccessoireController::class, 'update'])->middleware('can:Approvisionement Accessoires')->name('accessoires.approvisionner.update');

            // Controller pour gerer les Munitions
    Route::get('/munitions/create',[MunitionController::class, 'create'])->name('munitions.create');
    Route::get('/munitioncomptes/create/{munition}',[MunitionCompteController::class, 'create'])->name('munitioncomptes.create');
    Route::post('/munitions/store',[MunitionController::class, 'store'])->name('munitions.store');
    Route::post('/munitioncomptes/store',[MunitionCompteController::class, 'store'])->name('munitioncomptes.store');
    Route::get('/munitions/index',[MunitionController::class, 'index'])->name('munitions.index');
    Route::get('/munitions/{munition}/edit',[MunitionController::class, 'edit'])->name('munitions.edit');
    Route::put('munitioncomptes/update/{munition}', [MunitionCompteController::class, 'update'])->name('munitioncomptes.update');
    Route::get('munitioncomptes/{munition}/edit', [MunitionCompteController::class, 'edit'])->name('munitioncomptes.edit');
    Route::put('/munitions/{id}/update', [MunitionController::class, 'update'])->name('munitions.update');
    Route::get('/munitions/{id}/show', [MunitionController::class ,'show'])->name('munitions.show');
    Route::delete('/munitions/{munition}',[MunitionController::class, 'destroy'])->name('munitions.destroy');

    // Route AJAX pour récupérer les calibres par catégorie
    Route::get('/calibres-by-categorie/{categorieId}', [MunitionController::class, 'getCalibresByCategorie'])->name('calibres.by.categorie');


            //approvisionnement munition
    Route::get('munitions/approvisionner/create', [ApprovisionMunitionController::class, 'create'])->name('munitions.approve');
    Route::post('munitions/store/approvisionner', [ApprovisionMunitionController::class, 'store'])->name('munitions.approvisionner.store');
    Route::delete('utilisateur/approvision-munitions/{id}', [ApprovisionMunitionController::class, 'destroy'])->name('approvissionMunitions.destroy');
    Route::get('utilisateur/approvision-munitions/{id}/edit', [ApprovisionMunitionController::class, 'edit'])->name('munitions.approvisionner.edit');
    Route::put('utilisateur/approvision-munitions/{id}', [ApprovisionMunitionController::class, 'update'])->name('munitions.approvisionner.update');

        // Controller pour gerer les chargeurs
    Route::get('/chargeurs/create',[ChargeurController::class, 'create'])->name('chargeurs.create');
    Route::post('/chargeurs/store',[ChargeurController::class, 'store'])->name('chargeurs.store');
    Route::get('/chargeurs/index',[ChargeurController::class, 'index'])->name('chargeurs.index');
    Route::get('/chargeurs/{chargeur}/edit',[ChargeurController::class, 'edit'])->name('chargeurs.edit');
    Route::put('/chargeurs/{id}/update', [ChargeurController::class, 'update'])->name('chargeurs.update');
    Route::get('/chargeurs/{id}/show', [ChargeurController::class ,'show'])->name('chargeurs.show');
    Route::delete('/chargeurs/{chargeur}',[ChargeurController::class, 'destroy'])->name('chargeurs.destroy');
                //approvisionnement chargeur
    Route::get('chargeurs/approvisionner/create', [ApprovisionChargeurController::class, 'create'])->name('chargeurs.approve');
    Route::post('chargeurs/store/approvisionner', [ApprovisionChargeurController::class, 'store'])->name('chargeurs.approvisionner.store');
    Route::delete('utilisateur/approvision-chargeurs/{id}', [ApprovisionChargeurController::class, 'destroy'])->name('approvissionchargeurs.destroy');
    Route::get('utilisateur/approvision-chargeurs/{id}/edit', [ApprovisionChargeurController::class, 'edit'])->name('chargeurs.approvisionner.edit');
    Route::put('utilisateur/approvision-chargeurs/{id}', [ApprovisionChargeurController::class, 'update'])->name('chargeurs.approvisionner.update');

    // Controller pour gerer les materiaux spécifique
    Route::get('/materielspecifiques/create',[MaterielspecifiqueController::class, 'create'])->name('materielspecifiques.create');
    Route::post('/materielspecifiques/store',[MaterielspecifiqueController::class, 'store'])->name('materielspecifiques.store');
    Route::get('/materielspecifiques/index',[MaterielspecifiqueController::class, 'index'])->name('materielspecifiques.index');
    Route::get('/materielspecifiques/{materielspecifique}/edit',[MaterielspecifiqueController::class, 'edit'])->name('materielspecifiques.edit');
    Route::put('/materielspecifiques/{id}/update', [MaterielspecifiqueController::class, 'update'])->name('materielspecifiques.update');
    Route::delete('/materielspecifiques/{materielspecifique}',[MaterielspecifiqueController::class, 'destroy'])->name('materielspecifiques.destroy');


                // Controller pour gerer les Etats de besoin Armément
    Route::get('/besoinarmemas/create',[EtatbesoinArmemaController::class, 'create'])->name('besoinarmemas.create');
    Route::post('/besoinarmemas/store',[EtatbesoinArmemaController::class, 'store'])->name('besoinarmemas.store');
    Route::get('/besoinarmemas/index', [EtatbesoinArmemaController::class, 'index'])->name('besoinarmemas.index');
    Route::get('/utilisateur/besoinarmemas/{libelle_etatarme_id}', [EtatbesoinArmemaController::class, 'show'])->name('besoinarmemas.show');
    Route::get('/besoinarmemas/{libelle_etatarme_id}/edit', [EtatbesoinArmemaController::class, 'edit'])
     ->name('besoinarmemas.edit');
     Route::post('/besoinarmemas/{libelle_etatarme_id}/valider', [EtatbesoinArmemaController::class, 'valider'])->name('besoinarmemas.valider');
     Route::delete('/besoinarmemas/{libelle_etatarme_id}/destroy', [EtatbesoinArmemaController::class, 'destroy'])->name('besoinarmemas.destroy');
    Route::put('/utilisateur/besoinarmemas/{id}', [EtatbesoinArmemaController::class, 'update'])->name('besoinarmemas.update');
    Route::get('/besoinarmemas/print/{libelle_etatarme_id}', [EtatbesoinArmemaController::class, 'print'])
         ->name('besoinarmemas.print');
    Route::get('/besoinarmemas/imprimer/{libelle_etatarme_id}', [EtatbesoinArmemaController::class, 'imprimer'])
         ->name('besoinarmemas.imprimer');

    // Routes pour les besoins informatiques
    Route::get('/besoinsinformatiques/create',[App\Http\Controllers\Utilisateur\BesoinInformatiqueController::class, 'create'])->name('besoinsinformatiques.create');
    Route::post('/besoinsinformatiques/store',[App\Http\Controllers\Utilisateur\BesoinInformatiqueController::class, 'store'])->name('besoinsinformatiques.store');
    Route::get('/besoinsinformatiques/index', [App\Http\Controllers\Utilisateur\BesoinInformatiqueController::class, 'index'])->name('besoinsinformatiques.index');
    Route::get('/besoinsinformatiques/{libelle_etat_info_id}', [App\Http\Controllers\Utilisateur\BesoinInformatiqueController::class, 'show'])->name('besoinsinformatiques.show');
    Route::get('/besoinsinformatiques/{libelle_etat_info_id}/edit', [App\Http\Controllers\Utilisateur\BesoinInformatiqueController::class, 'edit'])->name('besoinsinformatiques.edit');
    Route::put('/besoinsinformatiques/{libelle_etat_info_id}', [App\Http\Controllers\Utilisateur\BesoinInformatiqueController::class, 'update'])->name('besoinsinformatiques.update');
    Route::delete('/besoinsinformatiques/{libelle_etat_info_id}/destroy', [App\Http\Controllers\Utilisateur\BesoinInformatiqueController::class, 'destroy'])->name('besoinsinformatiques.destroy');
    Route::get('/besoinsinformatiques/print/{libelle_etat_info_id}', [App\Http\Controllers\Utilisateur\BesoinInformatiqueController::class, 'print'])->name('besoinsinformatiques.print');

         // Controller pour gerer les Etats de besoin Armément
    Route::get('/affectarmes/create',[AffectarmeController::class, 'create'])->name('affectarmes.create');
    Route::post('/affectarmemas/store',[AffectarmeController::class, 'store'])->name('affectarmemas.store');
    Route::get('/affectarmemas/index', [AffectarmeController::class, 'index'])->name('affectarmemas.index');
    Route::get('/affectarmemas/{affectation}/edit',[AffectarmeController::class, 'edit'])->name('affectarmemas.edit');
    Route::put('/affectarmemas/{affectarme}/update', [AffectarmeController::class, 'update'])->name('affectarmemas.update');
    Route::delete('/affectarmemas/{affectarme}',[AffectarmeController::class, 'destroy'])->name('affectarmemas.destroy');
    Route::get('/affectarmemas/{id}/show', [AffectarmeController::class ,'show'])->name('affectarmemas.show');
    // Route::get('affectarmemas/{id}/reintegrer', [AffectarmeController::class, 'showReintegrationForm'])->name('utilisateur.affectarmemas.reintegrer.form');
    Route::post('affectarmemas/{id}/reintegrer', [AffectarmeController::class, 'reintegrer'])->name('affectarmemas.reintegrer');
    Route::get('/affectations/{id}/vue', [AffectarmeController::class, 'show1'])->name('affectarmemas.show1');
    Route::get('affectarmes/{id}/print', [AffectarmeController::class, 'print'])->name('affectarmes.print');


             // Controller pour gerer les Bon Armément
    Route::get('/bonarmements/create',[BonArmemaController::class, 'create'])->name('bonarmements.create');
    Route::post('/bonarmements/store',[BonArmemaController::class, 'store'])->name('bonarmements.store');
    Route::get('/bonarmements/index', [BonArmemaController::class, 'index'])->name('bonarmements.index');
    Route::get('/bonarmements/{id}/show', [BonArmemaController::class ,'show'])->name('bonarmements.show');
    Route::delete('bonarmements/{bonarmema}', [BonArmemaController::class, 'destroy'])->name('bonarmements.destroy');
    Route::get('/bonarmements/{bon}/edit', [BonArmemaController::class, 'edit'])->name('bonarmements.edit');
    Route::put('/bonarmements/{bon}/update', [BonArmemaController::class, 'update'])->name('bonarmements.update');
    Route::get('bonarmements/{id}/print', [BonArmemaController::class, 'printBon'])->name('bonarmements.print');
    Route::put('/bonarmements/{bon}/reintegrer', [BonArmemaController::class, 'reintegrer'])->name('bonarmements.reintegrer');

});
// Routes pour récupérer les comptes de munitions
Route::middleware(['auth'])->group(function () {
    Route::get('/munitions/{id}/comptes', [MunitionController::class, "getComptes"])->name('munitions.getcomptes');
    Route::get('/affectarmes/{id}/comptes', [AffectarmeController::class, "getComptes"])->name('affectarmes.getcomptes');
});

// Routes pour la gestion des pannes - Parc Casernement
Route::middleware(['auth'])->prefix('pannes')->name('pannes.')->group(function(){
    // CRUD des pannes
    Route::get('/', [PanneController::class, 'index'])->name('index');
    Route::get('/create', [PanneController::class, 'create'])->name('create')->middleware('can:créer Panne');
    Route::post('/', [PanneController::class, 'store'])->name('store')->middleware('can:créer Panne');
    Route::get('/{panne}', [PanneController::class, 'show'])->name('show')->middleware('can:show Panne');
    Route::get('/{panne}/edit', [PanneController::class, 'edit'])->name('edit')->middleware('can:modifier Panne');
    Route::put('/{panne}', [PanneController::class, 'update'])->name('update')->middleware('can:modifier Panne');
    Route::delete('/{panne}', [PanneController::class, 'destroy'])->name('destroy')->middleware('can:supprimer Panne');

    // Gestion des états de besoin liés aux pannes
    Route::get('/{panne}/creer-besoin', [PanneController::class, 'creerBesoin'])->name('creer-besoin')->middleware('can:créer Besoin');
    Route::post('/{panne}/store-besoin', [PanneController::class, 'storeBesoin'])->name('store-besoin')->middleware('can:créer Besoin');

    // Suppression de photos et documents
    Route::delete('/{panne}/photos/{index}', [PanneController::class, 'deletePhoto'])->name('delete-photo')->middleware('can:modifier Panne');
    Route::delete('/{panne}/documents/{index}', [PanneController::class, 'deleteDocument'])->name('delete-document')->middleware('can:modifier Panne');
});

// Routes CDU - Gestion des états de besoins
Route::middleware(['auth'])->name('cdu.')->prefix('cdu')->group(function(){
    Route::get('/besoins', [\App\Http\Controllers\CDU\CDUController::class, 'index'])->name('besoins.index');
    Route::get('/besoins/valides/liste', [\App\Http\Controllers\CDU\CDUController::class, 'valides'])->name('besoins.valides');
    Route::get('/besoins/{libelle_etat_id}', [\App\Http\Controllers\CDU\CDUController::class, 'show'])->name('besoins.show');
    Route::post('/besoins/{libelle_etat_id}/valider', [\App\Http\Controllers\CDU\CDUController::class, 'valider'])->name('besoins.valider');
    Route::post('/besoins/{libelle_etat_id}/rejeter', [\App\Http\Controllers\CDU\CDUController::class, 'rejeter'])->name('besoins.rejeter');
    Route::post('/besoins/{libelle_etat_id}/mettre-en-cours', [\App\Http\Controllers\CDU\CDUController::class, 'mettre_en_cours'])->name('besoins.mettre-en-cours');

    // Routes Besoins Casernement CDU
    Route::get('/besoins-casernement', [\App\Http\Controllers\CDU\BesoinCasernementCDUController::class, 'index'])->name('besoins-casernement.index');
    Route::get('/besoins-casernement/{libelle_etat_id}', [\App\Http\Controllers\CDU\BesoinCasernementCDUController::class, 'show'])->name('besoins-casernement.show');
    Route::post('/besoins-casernement/{libelle_etat_id}/valider', [\App\Http\Controllers\CDU\BesoinCasernementCDUController::class, 'valider'])->name('besoins-casernement.valider');
});

// Routes Trésorier - Consultation des états de besoins validés
Route::middleware(['auth'])->name('tresorier.')->prefix('tresorier')->group(function(){
    Route::get('/besoins', [\App\Http\Controllers\Tresorier\TresorierController::class, 'index'])->name('besoins.index');
    Route::get('/paiements-valides', [\App\Http\Controllers\Tresorier\TresorierController::class, 'paiementsValides'])->name('paiements.valides');

    // Véhicules
    Route::get('/besoins/vehicule/{libelle_etat_id}', [\App\Http\Controllers\Tresorier\TresorierController::class, 'showVehicule'])->name('besoins.vehicule.show');
    Route::get('/besoins/vehicule/{libelle_etat_id}/print', [\App\Http\Controllers\Tresorier\TresorierController::class, 'printVehicule'])->name('besoins.vehicule.print');
    Route::post('/besoins/vehicule/{libelle_etat_id}/valider-paiement', [\App\Http\Controllers\Tresorier\TresorierController::class, 'validerPaiementVehicule'])->name('besoins.vehicule.valider-paiement');

    // Armement
    Route::get('/besoins/armement/{libelle_etatarme_id}', [\App\Http\Controllers\Tresorier\TresorierController::class, 'showArmement'])->name('besoins.armement.show');
    Route::get('/besoins/armement/{libelle_etatarme_id}/print', [\App\Http\Controllers\Tresorier\TresorierController::class, 'printArmement'])->name('besoins.armement.print');
    Route::post('/besoins/armement/{libelle_etatarme_id}/valider-paiement', [\App\Http\Controllers\Tresorier\TresorierController::class, 'validerPaiementArmement'])->name('besoins.armement.valider-paiement');

    // Informatiques
    Route::get('/besoins/informatique/{libelle_etat_info_id}', [\App\Http\Controllers\Tresorier\TresorierController::class, 'showInformatique'])->name('besoins.informatique.show');
    Route::get('/besoins/informatique/{libelle_etat_info_id}/print', [\App\Http\Controllers\Tresorier\TresorierController::class, 'printInformatique'])->name('besoins.informatique.print');
    Route::post('/besoins/informatique/{libelle_etat_info_id}/valider-paiement', [\App\Http\Controllers\Tresorier\TresorierController::class, 'validerPaiementInformatique'])->name('besoins.informatique.valider-paiement');

    // Transmission
    Route::get('/besoins/transmission/{libelle_etat_id}', [\App\Http\Controllers\Tresorier\TresorierController::class, 'showTransmission'])->name('besoins.transmission.show');
    Route::get('/besoins/transmission/{libelle_etat_id}/print', [\App\Http\Controllers\Tresorier\TresorierController::class, 'printTransmission'])->name('besoins.transmission.print');
    Route::post('/besoins/transmission/{libelle_etat_id}/valider-paiement', [\App\Http\Controllers\Tresorier\TresorierController::class, 'validerPaiementTransmission'])->name('besoins.transmission.valider-paiement');

    // Casernement
    Route::get('/besoins/casernement/{libelle_etat_id}', [\App\Http\Controllers\Tresorier\TresorierController::class, 'showCasernement'])->name('besoins.casernement.show');
    Route::get('/besoins/casernement/{libelle_etat_id}/print', [\App\Http\Controllers\Tresorier\TresorierController::class, 'printCasernement'])->name('besoins.casernement.print');
    Route::post('/besoins/casernement/{libelle_etat_id}/valider-paiement', [\App\Http\Controllers\Tresorier\TresorierController::class, 'validerPaiementCasernement'])->name('besoins.casernement.valider-paiement');
});

// routes/web.php
Route::middleware(['auth'])->get('/utilisateur/get-calibres/{categorie_id}',
    [CallibreCatController::class, 'getByCategorie']
)->name('utilisateur.get-calibres');
Route::get('/getmunitionscomptes/{id}', [MunitionController::class, 'getComptes'])->name('getmunitionscomptes');

// Routes pour le module Mission
use App\Http\Controllers\MissionController;
Route::middleware(['auth'])->prefix('missions')->name('missions.')->group(function () {
    Route::get('/', [MissionController::class, 'index'])->name('index');
    Route::get('/create', [MissionController::class, 'create'])->name('create');
    Route::post('/', [MissionController::class, 'store'])->name('store');
    Route::get('/{mission}', [MissionController::class, 'show'])->name('show');
    Route::get('/{mission}/edit', [MissionController::class, 'edit'])->name('edit');
    Route::put('/{mission}', [MissionController::class, 'update'])->name('update');
    Route::delete('/{mission}', [MissionController::class, 'destroy'])->name('destroy');

    // Pour les admins de parc
    Route::get('/parc/mes-demandes', [MissionController::class, 'mesDemandes'])->name('mes-demandes');
    Route::post('/demandes/{demande}/traiter', [MissionController::class, 'traiterDemande'])->name('demandes.traiter');
});

//authentification
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

});

require __DIR__.'/auth.php';
