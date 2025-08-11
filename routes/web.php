<?php

use App\Http\Controllers\PostController;
use App\Http\Controllers\HomeController;
//*Paquete para interactuar con base de datos.
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;

//* al acceder a un endpoint desde el navegador laravel va comparando la ruta de arriba hacia abajo
//* por lo cual accedera a la primera ruta sobre la cual haga match.

Route::get('/', HomeController::class);


//*Grupo de rutas que no son limitadas a crud unicamente.(usarlas con rutas no convencionales con crud.)
Route::prefix('posts')->name('posts.')->controller(PostController::class)->group(function () {
    Route::get('/', 'index')->name('index');

    Route::get('/create', 'create')->name('create');

    Route::post('/post', 'store')->name('store');

    Route::get('/{post}', 'show')->name('show');

    Route::get('/{post}/edit', 'edit')->name('edit');

    Route::put('/{post}', 'update')->name('update');

    Route::delete('/{post}', 'destroy')->name('destroy');
});

Route::get('/prueba', function () {

    //*Diferentes maneras de consultar la base de datos.
    // $categories = DB::table('categories')
    //     ->get()
    //     ->where('id', '>=', 2);
    // $categories = DB::table('users')
    //     ->orderBy('id', 'asc')
    //     ->chunk(100, function ($users) {
    //         foreach ($users as $user) {
    //             echo $user->name . '<br>';
    //         }
    //     });
    // $categories = DB::table('users')
    //     ->orderBy('id')
    //     ->lazy()
    //     ->each(function ($user) {
    //         echo $user->name . '<br>';
    //     });
    // return $categories;

    //*Funciones de grupo en las consultas.
    // return DB::table('users')->count();
    // return DB::table('users')->max('id');
    // return DB::table('users')->min('id');

    // if (DB::table('users')->where('id', 1)->exists()) {
    //     return 'El usuario existe';
    // }
    // return 'El usuario no existe';

    //*Consultar unicamente campos específicos de un registro.
    // return DB::table('users')->where('id', 1)->select('name', 'email')->get();

    // return DB::table('users')->where('id', 1)
    //     ->select('name', 'email')
    //     ->selectRaw('UPPER(name) as name_uppercase')
    //     // ->whereRaw()
    //     ->get();

    //*Uso de consultas con inner joins.
    // return DB::table('posts')
    //     ->join('users', 'posts.user_id', '=', 'users.id')
    //     ->join('categories', 'posts.category_id', '=', 'categories.id')
    //     ->select('posts*', 'users.name as user_name', 'categories.name as category_name')
    //     ->get();

    //*Insertar varios registros a una tabla
    // DB::table('users')->insert(
    //     [


    //         [
    //             'name' => 'John Doe',
    //             'email' => 'john@example.com',
    //             'password' => bcrypt('password'),
    //         ],
    //         [
    //             'name' => 'Daniel Doe',
    //             'email' => 'daniel@example.com',
    //             'password' => bcrypt('password'),
    //         ]
    //     ]
    // );


    // //*Actualizar un registro en la tabla.
    // DB::table('users')
    //     ->where('id', 1)
    //     ->update(
    //         [
    //             'name' => 'Daniel Yair',
    //         ]
    //     );

    // return 'Usuarios insertados correctamente';

    //*Eliminar un registro en la tabla.
    DB::table('users')
        ->where('id', 1)
        ->delete();
    return 'Usuarios insertados correctamente';
});




// Route::get('/posts', [PostController::class, 'index'])->name('post.index');

// Route::get('/posts/create', [PostController::class, 'create']);

// Route::post('/posts/post', [PostController::class, 'store']);

// Route::get('/posts/{post}', [PostController::class, 'show']);

// Route::get('/posts/{post}/edit', [PostController::class, 'edit']);

// Route::put('/posts/{post}', [PostController::class, 'update']);

// Route::delete('/posts/{post}', [PostController::class, 'destroy']);

// //* Esto nos permite crear las 7 rutas para crear un crud en laravel en una sola línea a
// //* un controlador en específico.
// Route::resource('posts', PostController::class);



//* Esto nos permite crear las 7 rutas para crear un crud en laravel en una sola línea a
//* un controlador en específico exceptuando algunas rutas.
// Route::resource('posts', PostController::class)->except('create', 'edit');
// //*Crear rutas para una api exceptuando create y edit.
// Route::apiResource('posts', PostController::class)->except('create', 'edit');






//* Utilizo el método match por si quiero que la función de 2 métodos
//* web diferentes se aplique sobre un mismo endpoint.
// Route::match(['get', 'post'], '/contacto', function () {
//     return "hola desde método post o get.";
// });

//* Esta ruta se ejecutara antes de la ruta variable, por tanto no habra problema de
//*coincidencia.
// Route::get('/cursos/informacion', function ($curso) {
//     return "Bienvenido a la información del curso: $curso";
// });

//* Definir rutas con endpoints variables (parametros).
// Route::get('/cursos/{curso}', function ($curso) {
//     return "Bienvenido al curso: $curso";
// });

//* Definir rutas con mas de un parametro opcional
// Route::get('cursos/{curso}/{nivel?}', function ($curso, $nivel = null) {
//     if ($nivel != null) {
//         return "Bienvenido al curso: $nivel con nivel: $nivel";
//     }
//     return "Bienvenido al curso: $curso";
// });

//* Definir rutas con endpoints variables (parametros).
// Route::get('/cursos/{curso}/{categoria?}', function ($curso, $categoria = null) {
//     return "Bienvenido al curso: $curso con categoría: $categoria";
// })->whereAlpha(['curso', 'categoria']);

//* Definir rutas con nombre.
// Route::get('/cursos/{id}', function ($id) {
//     return "Bienvenido al curso id: $id";
// })->name("cursos.show");
