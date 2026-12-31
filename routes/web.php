<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\SolicitanteController;
use App\Http\Controllers\TerrestreController;
use App\Http\Controllers\TerrestreControllerPDF;
use App\Http\Controllers\TerrestreControlleradm;
use App\Http\Controllers\MonitoramentoController;
use App\Http\Controllers\aerioController;
use App\Http\Controllers\aerioControllerPDF;
use App\Http\Controllers\AeroControlleradm;
use App\Http\Controllers\apagaController;
use App\Http\Controllers\tempoRealController;
use App\Http\Controllers\soundController;
use App\Http\Controllers\ChecklistController;
use App\Http\Controllers\ChecklistControllerPDF;
use App\Http\Controllers\ChecklistControlleradm;
use App\Http\Controllers\MinhasSolicitacoesController;
use App\Http\Controllers\RelatorioController;
use App\Http\Controllers\ProdutoController;
use App\Http\Controllers\BuscaUsuarioController;
use App\Http\Controllers\ChecklistControllerPDFS;
use App\Http\Controllers\CnesController;
use App\Http\Controllers\Cnes1Controller;

Route::get('/', function () {
    return view('home');
});

Route::get('/sitemap.xml', function () {
    $base = rtrim(config('seo.url'), '/');
    $lastmod = date('Y-m-d', filemtime(resource_path('views/home.blade.php')) ?: time());

    $urls = [
        [
            'loc' => $base . '/',
            'lastmod' => $lastmod,
            'changefreq' => 'weekly',
            'priority' => '1.0',
        ],
    ];

    return response()->view('seo.sitemap', compact('urls'))
        ->header('Content-Type', 'application/xml; charset=UTF-8');
})->name('sitemap');

Auth::routes();

Route::get('/home', [HomeController::class, 'index'])->name('home');

Route::get('/app-android', function () {
    return view('appandroid.index');
})->name('app.android');

Route::get('/documentacao', function () {
    $html = file_get_contents(base_path('documentacao/index.html'));
    $html = str_replace('src="telas/', 'src="' . url('documentacao/telas') . '/', $html);

    return response($html, 200, ['Content-Type' => 'text/html; charset=UTF-8']);
})->name('documentacao');

Route::get('/documentacao/telas/{arquivo}', function ($arquivo) {
    abort_unless(preg_match('/^[A-Za-z0-9._-]+\.png$/', $arquivo), 404);
    $path = base_path('documentacao/telas/' . $arquivo);
    abort_unless(is_file($path), 404);

    return response()->file($path, ['Content-Type' => 'image/png']);
})->name('documentacao.telas');

Route::group(['middleware' => ['auth']], function() {

    Route::resource('roles', RoleController::class);
    Route::resource('users', UserController::class);
    Route::resource('solicitante', SolicitanteController::class);
    Route::resource('terrestre', TerrestreController::class);
    Route::resource('terrestreadm', TerrestreControlleradm::class);
    Route::resource('checklistadm', ChecklistControlleradm::class);

    Route::resource('aeroadm', AeroControlleradm::class);
    Route::resource('sound', soundController::class);
    Route::resource('checklist', ChecklistController::class);
    Route::get('relatorio', [RelatorioController::class, 'index']);
    Route::resource('pesquisar',ProdutoController::class);
    Route::resource('buscaUsuario',BuscaUsuarioController::class);

    Route::resource('sucesso', MonitoramentoController::class);
    Route::get('cnes/estabelecimento/{id}', [CnesController::class, 'estabelecimento']);
    Route::resource('cnes', CnesController::class);
    Route::resource('cnes1', Cnes1Controller::class);


    Route::resource('aerio', aerioController::class);
    Route::resource('apaga', apagaController::class);
    Route::resource('temporeal', tempoRealController::class);
    Route::resource('sound',soundController::class);
    Route::resource('minhassolicitacoes',MinhasSolicitacoesController::class);
    Route::get('checklistpdf/{id}', [ChecklistControllerPDF::class, 'index']); 
    Route::get('checklistpdfs/{id}', [ChecklistControllerPDFS::class, 'index']); 

        

    Route::get('pdf', [TerrestreControllerPDF::class, 'generatePDF']); 
    Route::get('aereoPdf', [aerioControllerPDF::class, 'generatePDF']); 

    
    // Route::resource('manual', ManualController::class); // ManualController não existe no projeto
  
    Route::get('import_exportpacie', 'App\Http\Controllers\Import_Export_ControllerPacie@importExport');
    Route::post('importpacie', 'App\Http\Controllers\Import_Export_ControllerPacie@import');
    Route::get('exportpacie', 'App\Http\Controllers\Import_Export_ControllerPacie@export');


    Route::get('import_export', 'App\Http\Controllers\Import_Export_Controller@index');
    Route::post('import', 'App\Http\Controllers\Import_Export_Controller@import');
    Route::get('export', 'App\Http\Controllers\Import_Export_Controller@export');


});




