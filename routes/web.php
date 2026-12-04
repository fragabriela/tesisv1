<?php

use App\Http\Controllers\AlumnoController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DocumentoController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TesisController;
use App\Http\Controllers\MiFormularioController;
use App\Http\Controllers\CarreraController;
use App\Http\Controllers\TutorController;
use App\Http\Controllers\MisAlumnosController;
use App\Http\Controllers\SeguimientoTesisController;
use App\Http\Controllers\PasswordController;
// Test routes
require __DIR__.'/test-backup.php';
require __DIR__.'/test-docker.php';
require __DIR__.'/test-dockerfile.php';
require __DIR__.'/debug-dockerfile.php';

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

// Authentication Routes
Route::get('login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('login', [LoginController::class, 'login']);
Route::post('logout', [LoginController::class, 'logout'])->name('logout');

// Registration Routes
use App\Http\Controllers\Auth\RegisterController;
Route::get('register', [RegisterController::class, 'showRegistrationForm'])->name('register');
Route::post('register', [RegisterController::class, 'register']);

// Welcome page
Route::get('/', [App\Http\Controllers\HomeController::class, 'index']);

// No permissions page
Route::get('/no-permissions', [App\Http\Controllers\HomeController::class, 'noPermissions'])->name('no-permissions')->middleware('auth');

// Diagnostic route to check user permissions
Route::get('/check-permissions', function() {
    if (auth()->check()) {
        $user = auth()->user();
        $permissions = $user->permissions()->pluck('name')->toArray();
        $roles = $user->roles()->pluck('name')->toArray();
        $hasVerDashboard = $user->can('ver dashboard');
        
        return response()->json([
            'user' => $user->only(['id', 'name', 'email']),
            'roles' => $roles,
            'permissions' => $permissions,
            'has_ver_dashboard' => $hasVerDashboard
        ]);
    } else {
        return response()->json([
            'message' => 'User is not logged in',
            'login_url' => route('login')
        ]);
    }
});

// Route to fix permissions for the current user
Route::get('/fix-permissions', function() {
    if (auth()->check()) {
        $user = auth()->user();
        
        // Get the 'ver dashboard' permission
        $permission = \Spatie\Permission\Models\Permission::where('name', 'ver dashboard')->first();
        
        // Create the permission if it doesn't exist
        if (!$permission) {
            $permission = \Spatie\Permission\Models\Permission::create(['name' => 'ver dashboard']);
        }
        
        // Check if user has the admin role
        $adminRole = \Spatie\Permission\Models\Role::where('name', 'administrador')->first();
        
        // If no admin role exists, create it
        if (!$adminRole) {
            $adminRole = \Spatie\Permission\Models\Role::create(['name' => 'administrador']);
            $adminRole->givePermissionTo($permission);
        } else {
            // Make sure the admin role has the permission
            $adminRole->givePermissionTo($permission);
        }
        
        // Assign the admin role to the current user
        $user->assignRole($adminRole);
        
        return redirect('/dashboard')->with('success', 'Permisos corregidos correctamente. Ahora deberías poder acceder al dashboard.');
    } else {
        return redirect()->route('login');
    }
});

// Route to fix routes
Route::get('/fix-routes', function() {
    // Clear route cache
    Artisan::call('route:clear');
    
    // Reload route list (not actually available, but we'll return the message)
    Artisan::call('route:list');
    
    return response()->json([
        'success' => true,
        'message' => 'Routes cache cleared successfully. You should be able to access the dashboard now.',
        'route_list' => Artisan::output()
    ]);
});

// Debug routes
Route::get('/fix-database', [App\Http\Controllers\DatabaseFixController::class, 'fixDatabaseStructure']);
Route::get('/database-diagnostic', function () {
    return view('debug.database-diagnostic');
});
Route::match(['post', 'put'], '/debug/log-form-data', [App\Http\Controllers\DebugController::class, 'logFormData']);

// Test dashboard permission route
Route::get('/test-dashboard-permission', function() {
    if (!auth()->check()) {
        return response()->json([
            'error' => 'Usuario no autenticado',
            'redirect' => route('login')
        ]);
    }
    
    $user = auth()->user();
    
    return response()->json([
        'user' => [
            'id' => $user->id,
            'name' => $user->name,
            'email' => $user->email
        ],
        'roles' => $user->roles->pluck('name'),
        'permissions' => $user->getAllPermissions()->pluck('name'),
        'can_ver_dashboard' => $user->can('ver dashboard'),
        'should_access_dashboard' => $user->can('ver dashboard') ? 'SÍ' : 'NO',
        'message' => $user->can('ver dashboard') 
            ? 'El usuario puede acceder al dashboard' 
            : 'El usuario NO puede acceder al dashboard - debería ver error 403'
    ]);
})->name('test.dashboard.permission');

// Refresh current user permissions
Route::get('/refresh-my-permissions', function() {
    if (!auth()->check()) {
        return redirect()->route('login');
    }
    
    // Clear permission cache
    app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();
    
    // Force refresh user permissions by re-loading the user
    $user = \App\Models\User::find(auth()->id());
    auth()->setUser($user);
    
    return redirect()->back()->with('success', 'Permisos actualizados. Los cambios deberían reflejarse ahora.');
})->name('refresh.permissions');

// Form submission monitor routes
Route::get('/debug/form-monitor', [App\Http\Controllers\DebugController::class, 'formSubmissionMonitor'])->name('debug.form.monitor');
Route::get('/debug/form-submissions', [App\Http\Controllers\DebugController::class, 'getFormSubmissions'])->name('debug.get.form.submissions');
Route::get('/debug/alumnos', [App\Http\Controllers\DebugController::class, 'getAlumnos'])->name('debug.get.alumnos');
Route::post('/debug/test-alumno-update', [App\Http\Controllers\DebugController::class, 'testAlumnoUpdate'])->name('debug.test.alumno.update');
Route::get('/debug/database-info', [App\Http\Controllers\DebugController::class, 'databaseInfo'])->name('debug.database.info');

Route::get('/debug/test-update/{id?}', function($id = null) {
    $alumno = null;
    $carreras = \App\Models\Carrera::all();
    
    if ($id) {
        $alumno = \App\Models\Alumno::find($id);
    }
    
    return view('debug.test-update-form', compact('alumno', 'carreras'));
});

Route::get('/debug/direct-update/{id}', function($id) {
    try {
        // Get the current alumno
        $alumno = \App\Models\Alumno::findOrFail($id);
        $oldName = $alumno->nombre;
        
        // Update using raw DB query to bypass any model issues
        $updated = \DB::table('alumnos')
            ->where('id', $id)
            ->update([
                'nombre' => $oldName . ' (updated via direct SQL)',
                'updated_at' => now()
            ]);
        
        return response()->json([
            'success' => true,
            'message' => 'Direct update completed',
            'result' => $updated,
            'alumno' => \App\Models\Alumno::find($id)
        ]);
    } catch (\Exception $e) {
        \Log::error('Direct update failed: ' . $e->getMessage());
        return response()->json([
            'success' => false,
            'error' => $e->getMessage()
        ], 500);
    }
});

Route::get('/api/schema/alumnos', function () {
    $columns = \DB::select('SHOW COLUMNS FROM alumnos');
    return response()->json([
        'table' => 'alumnos',
        'columns' => $columns,
        'has_direccion' => \Illuminate\Support\Facades\Schema::hasColumn('alumnos', 'direccion')
    ]);
});

Route::post('/api/test-alumno-create', function (\Illuminate\Http\Request $request) {
    try {
        $alumno = new \App\Models\Alumno();
        $alumno->nombre = $request->nombre;
        $alumno->apellido = $request->apellido;
        $alumno->email = $request->email;
        $alumno->telefono = $request->telefono;
        $alumno->cedula = $request->cedula;
        $alumno->matricula = $request->matricula;
        $alumno->fecha_nacimiento = $request->fecha_nacimiento;
        $alumno->id_carrera = $request->id_carrera;
        $alumno->estado = $request->estado;
        
        if (\Illuminate\Support\Facades\Schema::hasColumn('alumnos', 'direccion') && $request->has('direccion')) {
            $alumno->direccion = $request->direccion;
        }
        
        $alumno->save();
        
        return response()->json([
            'success' => true,
            'message' => 'Test alumno created successfully',
            'alumno' => $alumno
        ]);
    } catch (\Exception $e) {
        return response()->json([
            'success' => false,
            'message' => 'Error creating test alumno',
            'error' => $e->getMessage(),
            'trace' => $e->getTrace()
        ], 500);
    }
});

Route::get('/debug-carrera', function () {
    try {
        // Test database connection
        $connection = DB::connection()->getPdo();
        $database_name = DB::connection()->getDatabaseName();
        
        $data = [
            'connection' => 'Connected to database: ' . $database_name,
        ];
        
        // Test carrera creation
        $testCarrera = new App\Models\Carrera([
            'nombre' => 'Test Carrera ' . time(),
            'descripcion' => 'Prueba de creación desde debug route',
            'activo' => true,
        ]);
        $testCarrera->save();
        
        $data['carrera_created'] = 'Created test carrera with ID: ' . $testCarrera->id;
        $data['carrera_data'] = $testCarrera->toArray();
        
        // List all carreras
        $data['all_carreras'] = App\Models\Carrera::all()->toArray();
        
        return response()->json($data);
    } catch (\Exception $e) {
        return response()->json([
            'error' => $e->getMessage(),
            'trace' => $e->getTraceAsString()
        ], 500);
    }
});

Route::get('/debug-carrera-form', function () {
    return view('debug.carrera-form');
});

Route::get('/debug-alumno', function () {
    try {
        // Test database connection
        $connection = DB::connection()->getPdo();
        $database_name = DB::connection()->getDatabaseName();
        
        $data = [
            'connection' => 'Connected to database: ' . $database_name,
        ];
        
        // Get a random carrera for testing
        $carrera = App\Models\Carrera::first();
        
        if (!$carrera) {
            // Create a test carrera if none exists
            $carrera = new App\Models\Carrera([
                'nombre' => 'Test Carrera ' . time(),
                'descripcion' => 'Carrera de prueba',
                'activo' => true
            ]);
            $carrera->save();
        }
        
        // Test alumno creation
        $testAlumno = new App\Models\Alumno();
        $testAlumno->nombre = 'Nombre Test ' . time();
        $testAlumno->apellido = 'Apellido Test';
        $testAlumno->email = 'test' . time() . '@example.com';
        $testAlumno->telefono = '123456789';
        $testAlumno->cedula = 'C' . time();
        $testAlumno->matricula = 'M' . time();
        $testAlumno->fecha_nacimiento = '2000-01-01';
        $testAlumno->id_carrera = $carrera->id;
        $testAlumno->estado = 'activo';
        $testAlumno->save();
        
        $data['alumno_created'] = 'Created test alumno with ID: ' . $testAlumno->id;
        $data['alumno_data'] = $testAlumno->toArray();
        
        // List some alumnos
        $data['recent_alumnos'] = App\Models\Alumno::latest()->take(5)->get()->toArray();
        
        return response()->json($data);
    } catch (\Exception $e) {
        return response()->json([
            'error' => $e->getMessage(),
            'trace' => $e->getTraceAsString()
        ], 500);
    }
});

Route::get('/debug-alumno-form', function () {
    return view('debug.alumno-form');
});

Route::post('/debug-alumno-store', function (Illuminate\Http\Request $request) {
    try {
        $data = [
            'request_all' => $request->all(),
            'has_token' => $request->has('_token')
        ];
        
        // Validate the request
        $validator = Validator::make($request->all(), [
            'nombre' => 'required|string|max:255',
            'apellido' => 'required|string|max:255',
            'email' => 'required|string|email|max:255',
            'telefono' => 'required|string|max:20',
            'cedula' => 'required|string|max:20|unique:alumnos,cedula',
            'matricula' => 'required|string|max:20|unique:alumnos,matricula',
            'fecha_nacimiento' => 'required|date',
            'id_carrera' => 'required|exists:carreras,id',
            'estado' => 'required|in:activo,inactivo',
        ]);
        
        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()->toArray()
            ], 422);
        }
        
        // Create and save alumno
        $alumno = new App\Models\Alumno();
        $alumno->nombre = $request->nombre;
        $alumno->apellido = $request->apellido;
        $alumno->email = $request->email;
        $alumno->telefono = $request->telefono;
        $alumno->cedula = $request->cedula;
        $alumno->matricula = $request->matricula;
        $alumno->fecha_nacimiento = $request->fecha_nacimiento;
        $alumno->id_carrera = $request->id_carrera;
        $alumno->estado = $request->estado;
        if ($request->has('direccion')) {
            $alumno->direccion = $request->direccion;
        }
        $alumno->save();
        
        $data['success'] = true;
        $data['alumno'] = $alumno->toArray();
        
        return response()->json($data);
    } catch (\Exception $e) {
        return response()->json([
            'success' => false,
            'error' => $e->getMessage(),
            'trace' => $e->getTraceAsString()
        ], 500);
    }
});

Route::post('/debug-carrera-store', function (Illuminate\Http\Request $request) {
    try {
        $data = [
            'request_all' => $request->all(),
            'has_token' => $request->has('_token'),
            'nombre' => $request->nombre,
            'descripcion' => $request->descripcion,
            'has_activo' => $request->has('activo'),
            'activo_value' => $request->activo
        ];
        
        $carrera = new App\Models\Carrera();
        $carrera->nombre = $request->nombre;
        $carrera->descripcion = $request->descripcion;
        $carrera->activo = $request->has('activo');
        $carrera->save();
        
        $data['success'] = true;
        $data['carrera'] = $carrera->toArray();
        
        return response()->json($data);
    } catch (\Exception $e) {
        return response()->json([
            'success' => false,
            'error' => $e->getMessage(),
            'trace' => $e->getTraceAsString()
        ], 500);
    }
});

// Dashboard
Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard')->middleware('permission:ver dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/perfil/contrasena', [PasswordController::class, 'edit'])->name('perfil.password.edit');
    Route::put('/perfil/contrasena', [PasswordController::class, 'update'])->name('perfil.password.update');
});

Route::middleware(['auth', 'role.access:tutor'])->group(function () {
    Route::get('mis-alumnos', [MisAlumnosController::class, 'index'])->name('tutor.mis-alumnos');
});

Route::middleware(['auth', 'role.access:administrador,coordinador,tutor,alumno'])->prefix('seguimiento')->name('seguimiento.')->group(function () {
    Route::get('/', [SeguimientoTesisController::class, 'index'])->name('index');
    Route::get('/eventos', [SeguimientoTesisController::class, 'events'])->name('events');
});

Route::middleware(['auth', 'role.access:administrador,coordinador'])->prefix('seguimiento')->name('seguimiento.')->group(function () {
    Route::post('/', [SeguimientoTesisController::class, 'store'])->name('store');
    Route::put('/{seguimiento}', [SeguimientoTesisController::class, 'update'])->name('update');
    Route::delete('/{seguimiento}', [SeguimientoTesisController::class, 'destroy'])->name('destroy');
});

// Legacy routes
Route::get('/enviar-formulario', [MiFormularioController::class, 'index']);
Route::post('/guardar-formulario', [MiFormularioController::class, 'guardar'])->name('formulario.guardar');

// Tesis Routes - Todos los usuarios autenticados (con filtros por permisos)
Route::middleware(['auth'])->group(function () {
    Route::get('tesis', [TesisController::class, 'index'])->name('tesis.index')->middleware('permission:ver tesis');
    Route::get('tesis/create', [TesisController::class, 'create'])->name('tesis.create')->middleware('permission:crear tesis');
    Route::post('tesis', [TesisController::class, 'store'])->name('tesis.store')->middleware('permission:crear tesis');
    Route::get('tesis/{tesis}', [TesisController::class, 'show'])->name('tesis.show')->middleware('permission:ver tesis');
    Route::get('tesis/{tesis}/edit', [TesisController::class, 'edit'])->name('tesis.edit')->middleware('permission:editar tesis');
    Route::put('tesis/{tesis}', [TesisController::class, 'update'])->name('tesis.update')->middleware('permission:editar tesis');
    Route::delete('tesis/{tesis}', [TesisController::class, 'destroy'])->name('tesis.destroy')->middleware('permission:eliminar tesis');
    Route::get('tesis/export-pdf', [TesisController::class, 'exportPDF'])->name('tesis.export.pdf')->middleware('permission:exportar tesis');
    Route::get('tesis/export-excel', [TesisController::class, 'exportExcel'])->name('tesis.export.excel')->middleware('permission:exportar tesis');
});
// Carrera Routes - Solo Admin y Coordinador
Route::middleware(['auth', 'role.access:administrador,coordinador'])->group(function () {
    Route::get('carrera', [CarreraController::class, 'index'])->name('carrera.index')->middleware('permission:ver carreras');
    Route::get('carrera/create', [CarreraController::class, 'create'])->name('carrera.create')->middleware('permission:crear carreras');
    Route::post('carrera', [CarreraController::class, 'store'])->name('carrera.store')->middleware('permission:crear carreras');
    Route::get('carrera/export-pdf', [CarreraController::class, 'exportPDF'])->name('carrera.export.pdf')->middleware('permission:exportar carreras');
    Route::get('carrera/export-excel', [CarreraController::class, 'exportExcel'])->name('carrera.export.excel')->middleware('permission:exportar carreras');
    Route::post('carrera/import-excel', [CarreraController::class, 'importExcel'])->name('carrera.import.excel')->middleware('permission:crear carreras');
    Route::get('carrera/{carrera}', [CarreraController::class, 'show'])->name('carrera.show')->middleware('permission:ver carreras');
    Route::get('carrera/{carrera}/edit', [CarreraController::class, 'edit'])->name('carrera.edit')->middleware('permission:editar carreras');
    Route::put('carrera/{carrera}', [CarreraController::class, 'update'])->name('carrera.update')->middleware('permission:editar carreras');
    Route::delete('carrera/{carrera}', [CarreraController::class, 'destroy'])->name('carrera.destroy')->middleware('permission:eliminar carreras');
});

// Alumno Routes - Solo Admin y Coordinador
Route::middleware(['auth', 'role.access:administrador,coordinador'])->group(function () {
    Route::get('alumno', [AlumnoController::class, 'index'])->name('alumno.index')->middleware('permission:ver alumnos');
    Route::get('alumno/create', [AlumnoController::class, 'create'])->name('alumno.create')->middleware('permission:crear alumnos');
    Route::post('alumno', [AlumnoController::class, 'store'])->name('alumno.store')->middleware('permission:crear alumnos');
    Route::post('alumno/guardar', [AlumnoController::class, 'store'])->name('alumno.guardar')->middleware('permission:crear alumnos');
    Route::get('alumno/export-pdf', [AlumnoController::class, 'exportPDF'])->name('alumno.export.pdf')->middleware('permission:exportar alumnos');
    Route::get('alumno/export-excel', [AlumnoController::class, 'exportExcel'])->name('alumno.export.excel')->middleware('permission:exportar alumnos');
    Route::post('alumno/import-excel', [AlumnoController::class, 'importExcel'])->name('alumno.import.excel')->middleware('permission:crear alumnos');
    Route::get('alumno/{alumno}', [AlumnoController::class, 'show'])->name('alumno.show')->middleware('permission:ver alumnos');
    Route::get('alumno/{alumno}/edit', [AlumnoController::class, 'edit'])->name('alumno.edit')->middleware('permission:editar alumnos');
    Route::put('alumno/{alumno}', [AlumnoController::class, 'update'])->name('alumno.update')->middleware('permission:editar alumnos');
    Route::delete('alumno/{alumno}', [AlumnoController::class, 'destroy'])->name('alumno.destroy')->middleware('permission:eliminar alumnos');
    Route::get('alumno/delete/{id}', [AlumnoController::class, 'destroy'])->name('alumno.delete')->middleware('permission:eliminar alumnos');
});

// Tutor Routes - Solo Admin y Coordinador
Route::middleware(['auth', 'role.access:administrador,coordinador'])->group(function () {
    Route::get('tutor', [TutorController::class, 'index'])->name('tutor.index')->middleware('permission:ver tutores');
    Route::get('tutor/create', [TutorController::class, 'create'])->name('tutor.create')->middleware('permission:crear tutores');
    Route::post('tutor', [TutorController::class, 'store'])->name('tutor.store')->middleware('permission:crear tutores');
    Route::get('tutor/{tutor}', [TutorController::class, 'show'])->name('tutor.show')->middleware('permission:ver tutores');
    Route::get('tutor/{tutor}/edit', [TutorController::class, 'edit'])->name('tutor.edit')->middleware('permission:editar tutores');
    Route::put('tutor/{tutor}', [TutorController::class, 'update'])->name('tutor.update')->middleware('permission:editar tutores');
    Route::delete('tutor/{tutor}', [TutorController::class, 'destroy'])->name('tutor.destroy')->middleware('permission:eliminar tutores');
    Route::get('tutor/export-pdf', [TutorController::class, 'exportPDF'])->name('tutor.export.pdf')->middleware('permission:exportar tutores');
    Route::get('tutor/export-excel', [TutorController::class, 'exportExcel'])->name('tutor.export.excel')->middleware('permission:exportar tutores');
    Route::post('tutor/import-excel', [TutorController::class, 'importExcel'])->name('tutor.import.excel')->middleware('permission:crear tutores');
});

// Las rutas de proyectos ahora se encuentran en routes/proyectos.php

// Admin Routes - User Management
Route::middleware(['auth'])->prefix('admin')->name('admin.')->group(function () {
    // Users
    Route::get('users', [App\Http\Controllers\Admin\UserManagementController::class, 'index'])->name('users.index')->middleware('role.access:administrador');
    Route::post('users', [App\Http\Controllers\Admin\UserManagementController::class, 'store'])->name('users.store')->middleware('role.access:administrador');
    Route::get('users/{id}', [App\Http\Controllers\Admin\UserManagementController::class, 'show'])->name('users.show')->middleware('role.access:administrador');
    Route::put('users/{id}', [App\Http\Controllers\Admin\UserManagementController::class, 'update'])->name('users.update')->middleware('role.access:administrador');
    Route::delete('users/{id}', [App\Http\Controllers\Admin\UserManagementController::class, 'destroy'])->name('users.destroy')->middleware('role.access:administrador');
    Route::put('users/{id}/roles', [App\Http\Controllers\Admin\UserManagementController::class, 'updateRoles'])->name('users.roles.update')->middleware('role.access:administrador');
    Route::put('users/{id}/associate', [App\Http\Controllers\Admin\UserManagementController::class, 'associateRecords'])->name('users.associate')->middleware('role.access:administrador');
    Route::get('users/{id}/association-data', [App\Http\Controllers\Admin\UserManagementController::class, 'getAssociationData'])->name('users.association-data')->middleware('role.access:administrador');
    
    // Roles and Permissions
    Route::get('roles', [App\Http\Controllers\Admin\UserManagementController::class, 'rolesIndex'])->name('roles.index')->middleware('role.access:administrador');
    Route::post('roles', [App\Http\Controllers\Admin\UserManagementController::class, 'storeRole'])->name('roles.store')->middleware('role.access:administrador');
    Route::get('roles/{id}', [App\Http\Controllers\Admin\UserManagementController::class, 'showRole'])->name('roles.show')->middleware('role.access:administrador');
    Route::put('roles/{id}', [App\Http\Controllers\Admin\UserManagementController::class, 'updateRole'])->name('roles.update')->middleware('role.access:administrador');
    Route::delete('roles/{id}', [App\Http\Controllers\Admin\UserManagementController::class, 'destroyRole'])->name('roles.destroy')->middleware('role.access:administrador');
    Route::put('roles/{id}/permissions', [App\Http\Controllers\Admin\UserManagementController::class, 'updateRolePermissions'])->name('roles.permissions.update')->middleware('role.access:administrador');
    
    // General routes
    Route::get('permissions', [App\Http\Controllers\Admin\UserManagementController::class, 'getPermissions'])->name('permissions')->middleware('role.access:administrador');
    Route::get('roles-list', [App\Http\Controllers\Admin\UserManagementController::class, 'getRoles'])->name('roles')->middleware('role.access:administrador');
});

// Documento Routes
Route::middleware(['auth'])->group(function () {
    Route::get('documento', [DocumentoController::class, 'index'])->name('documento.index')->middleware('permission:ver documentos');
    Route::get('documento/data', [DocumentoController::class, 'getData'])->name('documento.data');
    Route::get('documento/create', [DocumentoController::class, 'create'])->name('documento.create')->middleware('permission:crear documentos');
    Route::get('documento/{documento}/reconvertir', [DocumentoController::class, 'reconvertirDocumento'])->name('documento.reconvertir')->middleware('permission:editar documentos');
    Route::get('documento/debug', function() {
        $tesis = \App\Models\Tesis::all();
        return view('documentos.debug', compact('tesis'));
    })->name('documento.debug');
    
    // Ruta temporal para test del formulario
    Route::get('documento/test-form', function() {
        return view('test_form_documento');
    })->name('documento.test-form');
    Route::post('documento', [DocumentoController::class, 'store'])->name('documento.store')->middleware('permission:crear documentos');
    Route::get('documento/{documento}', [DocumentoController::class, 'show'])->name('documento.show')->middleware('permission:ver documentos');
    Route::get('documento/{documento}/edit', [DocumentoController::class, 'edit'])->name('documento.edit')->middleware('permission:editar documentos');
    Route::put('documento/{documento}', [DocumentoController::class, 'update'])->name('documento.update')->middleware('permission:editar documentos');
    Route::delete('documento/{documento}', [DocumentoController::class, 'destroy'])->name('documento.destroy')->middleware('permission:eliminar documentos');
    
    // AJAX routes para comentarios
    Route::post('documento/{documento}/comentario', [DocumentoController::class, 'agregarComentario'])->name('documento.comentario.agregar');
    Route::post('comentario/{comentario}/responder', [DocumentoController::class, 'responderComentario'])->name('comentario.responder');
    
    // Ruta para subir imágenes del editor TinyMCE
    Route::post('documento/upload-image', [DocumentoController::class, 'uploadImage'])->name('documento.upload-image');
});

// Ruta de prueba temporal sin middleware
Route::get('documento-test', [DocumentoController::class, 'index'])->name('documento.test');

// Ruta para verificar tesis repo path
Route::get('check-tesis-path/{id?}', function($id = 22) {
    $tesis = \App\Models\Tesis::find($id);
    
    if (!$tesis) {
        return "❌ Tesis con ID $id no encontrada<br><br>Tesis disponibles:<br>" . 
               \App\Models\Tesis::all()->map(function($t) { 
                   return "ID: {$t->id} - proyecto_id: {$t->proyecto_id} - project_repo_path: {$t->project_repo_path}"; 
               })->implode('<br>');
    }
    
    $dockerfilePath = $tesis->project_repo_path . '/Dockerfile';
    $composePath = $tesis->project_repo_path . '/docker-compose.yml';
    
    $html = "<h3>Verificación de Tesis ID: $id</h3>";
    $html .= "<strong>project_repo_path:</strong> {$tesis->project_repo_path}<br><br>";
    
    $html .= "<strong>Dockerfile:</strong> $dockerfilePath<br>";
    $html .= "<strong>Existe:</strong> " . (file_exists($dockerfilePath) ? "✅ SÍ" : "❌ NO") . "<br><br>";
    
    $html .= "<strong>docker-compose.yml:</strong> $composePath<br>";
    $html .= "<strong>Existe:</strong> " . (file_exists($composePath) ? "✅ SÍ" : "❌ NO") . "<br><br>";
    
    if (file_exists($dockerfilePath)) {
        $html .= "<strong>Información del Dockerfile:</strong><br>";
        $html .= "Tamaño: " . filesize($dockerfilePath) . " bytes<br>";
        $html .= "Es legible: " . (is_readable($dockerfilePath) ? "✅ SÍ" : "❌ NO") . "<br><br>";
    }
    
    if (is_dir($tesis->project_repo_path)) {
        $files = array_diff(scandir($tesis->project_repo_path), ['.', '..']);
        $html .= "<strong>Contenido del directorio:</strong><br>" . implode('<br>', array_map(function($f) { return "- $f"; }, $files));
    }
    
    return $html;
});



