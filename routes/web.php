<?php  

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ResultatController;

Route::view('/', 'accueil');

Route::view('/presentation', 'presentation');

Route::get('/resultat',[ResultatController::class,'index']);

Route::view('/contact','contact');

?>