<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Person;
use App\Services\PersonService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class PersonController extends Controller
{
    protected $personService;
    
    public function __construct(PersonService $personService)
    {
        $this->personService = $personService;
    }

    public function index(Request $request)
    {
        $query = Person::select('id', 'first_name', 'last_name', 'cargo', 'tramite', 'email', 'phone');
        $sortable = [
            'id' => 'id',
            'first_name' => 'first_name',
            'last_name' => 'last_name',
            'cargo' => 'cargo',
            'tramite' => 'tramite',
            'email' => 'email',
            'phone' => 'phone',
        ];
        $sortBy = $sortable[$request->sort_by] ?? 'id';
        $query->orderBy($sortBy, $request->sort_order ?? 'asc');
        $personas = $query->paginate($request->get('per_page', 5));
        return response()->json($personas);
    }
    
    
    /*  modificacion temporal*
    Public function index(Request $request)
    {
        $personas = Person::select('id', 'first_name', 'last_name', 'cargo', 'tramite', 'email', 'phone')->paginate($request->get('per_page', 1));
        return response()->json($personas);
    }
    */



    // public function index(Request $request)
    // {
    //     try {
    //         $result = $this->personService->getAllPaginated($request);
    //         return response()->json($result);
    //     } catch (\Exception $e) {
    //         Log::error('Error en PersonController@index: ' . $e->getMessage());
    //         return response()->json([
    //             'message' => 'Error al cargar personas',
    //             'error' => $e->getMessage()
    //         ], 500);
    //     }
    // }
    
    public function store(Request $request)
    {
        try {
            $validated = $request->validate([
                'first_name' => 'required|string|max:255',
                'last_name' => 'required|string|max:255',
                'cargo' => 'nullable|string|max:255',
                'tramite' => 'nullable|string|max:255',
                'email' => 'required|email|unique:persons,email',
                'phone' => 'nullable|string|max:20'
            ]);
            
            $person = $this->personService->create($validated);
            
            return response()->json($person, 201);
            
        } catch (\Exception $e) {
            Log::error('Error en PersonController@store: ' . $e->getMessage());
            return response()->json([
                'message' => 'Error al guardar la persona',
                'error' => $e->getMessage()
            ], 500);
        }
    }
    
    public function update(Request $request, Person $person)
    {
        try {
            $validated = $request->validate([
                'first_name' => 'required|string|max:255',
                'last_name' => 'required|string|max:255',
                'cargo' => 'nullable|string|max:255',
                'tramite' => 'nullable|string|max:255',
                'email' => 'required|email|unique:persons,email,' . $person->id,
                'phone' => 'nullable|string|max:20'
            ]);
            
            $updated = $this->personService->update($person, $validated);
            
            return response()->json($updated);
            
        } catch (\Exception $e) {
            Log::error('Error en PersonController@update: ' . $e->getMessage());
            return response()->json([
                'message' => 'Error al actualizar la persona',
                'error' => $e->getMessage()
            ], 500);
        }
    }
    
    public function destroy(Person $person)
    {
        try {
            $result = $this->personService->delete($person);
            return response()->json($result);
            
        } catch (\Exception $e) {
            Log::error('Error en PersonController@destroy: ' . $e->getMessage());
            return response()->json([
                'message' => 'Error al eliminar la persona',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}