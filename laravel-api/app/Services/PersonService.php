<?php

namespace App\Services;

use App\Models\Person;
use Spatie\QueryBuilder\QueryBuilder;
use Spatie\QueryBuilder\AllowedFilter;
use Illuminate\Http\Request;

class PersonService
{
    public function getAllPaginated(Request $request)
    {
        $perPage = (int) $request->get('per_page', 10);
        $sortBy = $request->get('sortBy', 'id');
        $descending = filter_var($request->get('descending', false), FILTER_VALIDATE_BOOLEAN);
        
        // IMPORTANTE: allowedFilters debe recibir argumentos separados, NO un array
        $query = QueryBuilder::for(Person::class)
            ->allowedFilters(
                'first_name',
                'last_name',
                'cargo',
                'tramite',
                'email',
                'phone',
                AllowedFilter::exact('id')
            )
            ->allowedSorts(
                'id',
                'first_name',
                'last_name',
                'cargo',
                'tramite',
                'email',
                'phone',
                'created_at',
                'updated_at'
            )
            ->defaultSort('-id');
        
        // Aplicar ordenamiento manualmente (para mantener compatibilidad con tu frontend)
        if ($sortBy && in_array($sortBy, ['id', 'first_name', 'last_name', 'cargo', 'tramite', 'email', 'phone'])) {
            $direction = $descending ? 'desc' : 'asc';
            $query->orderBy($sortBy, $direction);
        }
        
        // Manejar paginación especial
        if ($perPage === 0) {
            $data = $query->get();
            return [
                'data' => $data,
                'current_page' => 1,
                'per_page' => 0,
                'total' => $data->count(),
                'last_page' => 1,
            ];
        }
        
        // Paginación normal
        $paginated = $query->paginate($perPage);
        $paginated->appends($request->query());
        
        return $paginated;
    }
    
    public function create(array $data)
    {
        return Person::create($data);
    }
    
    public function update(Person $person, array $data)
    {
        $person->update($data);
        return $person;
    }
    
    public function delete(Person $person)
    {
        $person->delete();
        return ['message' => 'Eliminado correctamente'];
    }
}