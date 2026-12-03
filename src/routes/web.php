<?php
use App\Models\Employee;
use App\Models\Note;
use Illuminate\Support\Facades\Route;

Route::view('/about', 'landing.about')->name('about');
Route::view('/contact', 'landing.contact')->name('contact');
Route::view('/services', 'landing.services')->name('services');
Route::view('/', 'landing.index')->name('home');

Route::get('/crear-nota', function () {
    $note = new Note();
    $note->title = 'Mi primer nota';
    $note->description = 'Descripción de la nota';
    $note->done = false;
    $note->save();
    return 'Nota creada';
});

Route::get('/eliminar-nota', function () {
    $note = Note::first();
    if ($note) {
        $note->delete();
        return 'Nota eliminada con éxito';
    }
    return 'No hay notas para eliminar';
});

Route::get('/crear-empleado', function () {
    Employee::create([
        'emp_id' => 1,
        'emp_firstname' => 'Mateo',
        'emp_lastname' => 'Pascual Sánchez',
        'emp_birth_date' => '2006-02-16',
        'emp_hire_date' => '2026-12-3',
        'salary' => 1850.50,
    ]);
    return 'Empleado creado';
});