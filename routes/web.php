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
Route::middleware(['auth', 'web'])->group(function () {
    // Route accessible même avec mot de passe par défaut
    Route::get('/password/change', [PasswordController::class, 'showChangeForm'])
         ->name('password.change')
         ->withoutMiddleware([ForcePasswordChange::class]);

    Route::post('/password/change', [PasswordController::class, 'updatePassword'])
         ->name('password.update');
});
// Route::middleware(['auth', 'role:admin'])->name('admin.')->prefix('admin')->group(function(){
Route::middleware(['auth'])->group(function () {
    Route::resource('messages', MessageController::class)->only([
        'index', 'create', 'store', 'show'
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
    });

Route::middleware(['auth'])->name('utilisateur.')->prefix('utilisateur')->group(function(){

    // Controller pour gerer les vehicules
    Route::get('/vehicules/create',[VehiculeController::class, 'create'])->name('vehicules.create');
    Route::post('/vehicules/store',[VehiculeController::class, 'store'])->name('vehicules.store');
    Route::get('/vehicules/index',[VehiculeController::class, 'index'])->name('vehicules.index');
    Route::get('/vehicules/{vehicule}/edit',[VehiculeController::class, 'edit'])->name('vehicules.edit');
    Route::put('/vehicules/{id}/update', [VehiculeController::class, 'update'])->name('vehicules.update');
    Route::get('/vehicules/{id}/show', [VehiculeController::class ,'show'])->name('vehicules.show');
    Route::delete('/vehicules/{vehicule}',[VehiculeController::class, 'destroy'])->name('vehicules.destroy');

    // Controller pour gerer les Materiels informatiques
    Route::get('/informatiques/create',[InformatiqueController::class, 'create'])->name('informatiques.create');
    Route::post('/informatiques/store',[InformatiqueController::class, 'store'])->name('informatiques.store');
    Route::get('/informatiques/index',[InformatiqueController::class, 'index'])->name('informatiques.index');
    Route::get('/informatiques/{informatique}/edit',[InformatiqueController::class, 'edit'])->name('informatiques.edit');
    Route::put('/informatiques/{id}/update', [InformatiqueController::class, 'update'])->name('informatiques.update');
    Route::get('/informatiques/{id}/show', [InformatiqueController::class ,'show'])->name('informatiques.show');
    Route::delete('/informatiques/{informatique}',[InformatiqueController::class, 'destroy'])->name('informatiques.destroy');

        // Controller pour gerer les maintenances
    Route::get('/maintenances/create',[MaintenanceController::class, 'create'])->name('maintenances.create');
    Route::post('/maintenances/store',[MaintenanceController::class, 'store'])->name('maintenances.store');
    Route::get('/maintenances/index',[MaintenanceController::class, 'index'])->name('maintenances.index');
    Route::get('/maintenances/{maintenance}/edit',[MaintenanceController::class, 'edit'])->name('maintenances.edit');
    Route::put('/maintenances/{id}/update', [MaintenanceController::class, 'update'])->name('maintenances.update');
    Route::get('/maintenances/{id}/show', [MaintenanceController::class ,'show'])->name('maintenances.show');
    Route::delete('/maintenances/{maintenance}',[MaintenanceController::class, 'destroy'])->name('maintenances.destroy');

    Route::put('/engins/suite/{id}', [SuiviMaintenanceController::class, 'store'])->name('engins.suite');

        // Controller pour gerer les conducteurs
    Route::get('/conducteurs/create',[ConducteurController::class, 'create'])->name('conducteurs.create');
    Route::post('/conducteurs/store',[ConducteurController::class, 'store'])->name('conducteurs.store');
    Route::get('/conducteurs/index',[ConducteurController::class, 'index'])->name('conducteurs.index');
    Route::get('/conducteurs/{conducteur}/edit',[ConducteurController::class, 'edit'])->name('conducteurs.edit');
    Route::put('/conducteurs/{id}/update', [ConducteurController::class, 'update'])->name('conducteurs.update');
    Route::get('/conducteurs/{id}/show', [ConducteurController::class ,'show'])->name('conducteurs.show');
    Route::delete('/conducteurs/{conducteur}',[ConducteurController::class, 'destroy'])->name('conducteurs.destroy');
        // Controller pour gerer les affectations
    Route::get('/affectations/create',[AffectationController::class, 'create'])->name('affectations.create');
    Route::post('/affectations/store',[AffectationController::class, 'store'])->name('affectations.store');
    Route::get('/affectations/index',[AffectationController::class, 'index'])->name('affectations.index');
    Route::get('/affectations/{affectation}/edit',[AffectationController::class, 'edit'])->name('affectations.edit');
    Route::put('/affectations/{id}/update', [AffectationController::class, 'update'])->name('affectations.update');
    Route::get('/affectations/{id}/show', [AffectationController::class ,'show'])->name('affectations.show');
    Route::delete('/affectations/{affectation}',[AffectationController::class, 'destroy'])->name('affectations.destroy');

    Route::post('/affectations/{id}/reintegration', [AffectationController::class, 'reintegration'])->name('affectations.reintegration');

            // Controller pour gerer les Etats de besoin
    Route::get('/besoins/create',[BesoinController::class, 'create'])->name('besoins.create');
    Route::post('/besoins/store',[BesoinController::class, 'store'])->name('besoins.store');
    Route::get('/besoins/index', [BesoinController::class, 'index'])->name('besoins.index');
    Route::get('/utilisateur/besoins/{libelle_etat_id}', [BesoinController::class, 'show'])->name('besoins.show');
    Route::get('/besoins/{libelle_etat_id}/edit', [BesoinController::class, 'edit'])
     ->name('besoins.edit');
     Route::post('/besoins/{libelle_etat_id}/valider', [BesoinController::class, 'valider'])->name('besoins.valider');
     Route::delete('/besoins/{libelle_etat_id}/destroy', [BesoinController::class, 'destroy'])->name('besoins.destroy');
    Route::put('/utilisateur/besoins/{id}', [BesoinController::class, 'update'])->name('besoins.update');
    Route::get('/besoins/print/{libelle_etat_id}', [BesoinController::class, 'print'])
         ->name('besoins.print');
    Route::get('/besoins/imprimer/{libelle_etat_id}', [BesoinController::class, 'imprimer'])
         ->name('besoins.imprimer');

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
    Route::get('/armes/create',[ArmeController::class, 'create'])->name('armes.create');
    Route::post('/armes/store',[ArmeController::class, 'store'])->name('armes.store');
    Route::get('/armes/index',[ArmeController::class, 'index'])->name('armes.index');
    Route::get('/armes/{arme}/edit',[ArmeController::class, 'edit'])->name('armes.edit');
    Route::put('/armes/{id}/update', [ArmeController::class, 'update'])->name('armes.update');
    Route::get('/armes/{id}/show', [ArmeController::class ,'show'])->name('armes.show');
    Route::delete('/armes/{arme}',[ArmeController::class, 'destroy'])->name('armes.destroy');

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
// Route::get('/getmunitionscomptes/{id}', [MunitionController::class, 'getComptes'])->name('get.munitions.comptes');
    Route::get('/getmunitionscomptes/{id}', [MunitionController::class, "getComptes"])->name('getmunitionscomptes');
    Route::get('/getmunitionscomptes/{id}', [AffectarmeController::class, "getComptes"])->name('getmunitionscomptes');


// routes/api.php
Route::get('/munitions/{munition}/comptes', function(AffectarmeController $munition) {
    return response()->json(
        $munition->comptes()->select('id', 'cat_nom', 'nombre')->get()
    );
});

//authentification
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

});

require __DIR__.'/auth.php';
