<?php

namespace App\Http\Controllers;

use App\Models\Person;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PersonController extends Controller
{
    /**
     * Lista todos os registros da tabela persons.
     */
    public function index()
    {
        return Person::all();
    }

    /**
     * Cria uma nova pessoa no banco.
     */
    public function store(Request $request)
    {
        $validated = $request->validate($this->personValidationRules());

        $person = new Person();
        $person->fill($validated);
        $person->save();

        return $person;
    }

    /**
     * Exibe uma pessoa específica pelo id.
     */
    public function show($id)
    {
        return Person::findOrFail($id);
    }

    /**
     * Atualiza uma pessoa já existente.
     */
    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'max:191',
                Rule::unique('persons', 'name')->ignore($id),
            ],
        ]);

        $person = Person::findOrFail($id);
        $person->fill($validated);
        $person->save();

        return $person;
    }

    /**
     * Remove uma pessoa do banco.
     */
    public function destroy($id)
    {
        $person = Person::find($id);

        if (! $person) {
            return response()->json([
                'message' => 'Pessoa não encontrada ou já foi removida',
            ], 404);
        }

        $person->delete();

        return response()->json([
            'message' => 'deletado',
        ], 200);
    }

    /**
     * Salva várias pessoas em uma única requisição.
     */
    public function storeMany(Request $request)
    {
        $validated = $request->validate([
            '*.name' => $this->personValidationRules()['name'],
        ], [
            '*.name.required' => 'Cada item precisa ter um nome.',
            '*.name.string' => 'Cada nome precisa ser um texto.',
            '*.name.max' => 'Cada nome pode ter no máximo 191 caracteres.',
            '*.name.unique' => 'Um ou mais nomes já existem no banco.',
        ]);

        $persons = [];

        foreach ($validated as $item) {
            $person = new Person();
            $person->name = $item['name'];
            $person->save();

            $persons[] = $person;
        }

        return response()->json($persons, 201);
    }

    /**
     * Remove várias pessoas usando uma lista de ids.
     */
    public function destroyMany(Request $request)
    {
        $validated = $request->validate([
            '*' => 'integer|exists:persons,id',
        ]);

        Person::whereIn('id', $validated)->delete();

        return response()->json([
            'message' => 'deletados com sucesso',
        ], 200);
    }

    /**
     * Regras de validação para o campo name.
     */
    protected function personValidationRules(): array
    {
        return [
            'name' => [
                'required',
                'regex:/^[\pL\s]+$/u',
                'string',
                'max:191',
                Rule::unique('persons', 'name'),

            ],

            'email' => [
                'nullable',
                'string',
                'email',
                'max:191',
                Rule::unique('persons', 'email'),
            ],
        ];
    }
}
