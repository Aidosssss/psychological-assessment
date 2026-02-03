<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreMilitaryPersonnelRequest;
use App\Http\Requests\UpdateMilitaryPersonnelRequest;
use App\Models\MilitaryPersonnel;
use Illuminate\Http\Request;

class MilitaryPersonnelController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = MilitaryPersonnel::with('creator');

        // Поиск
        if ($search = $request->get('search')) {
            $query->search($search);
        }

        // Фильтр по подразделению
        if ($unit = $request->get('unit')) {
            $query->byUnit($unit);
        }

        // Фильтр по званию
        if ($rank = $request->get('rank')) {
            $query->byRank($rank);
        }

        // Фильтр по статусу
        if ($request->has('is_active')) {
            $query->where('is_active', $request->boolean('is_active'));
        }

        $personnel = $query->latest()->paginate(15)->withQueryString();

        // Получаем уникальные значения для фильтров
        $units = MilitaryPersonnel::distinct()->pluck('unit');
        $ranks = MilitaryPersonnel::distinct()->pluck('rank');

        return view('military-personnel.index', compact('personnel', 'units', 'ranks'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $ranks = $this->getRanks();
        return view('military-personnel.create', compact('ranks'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreMilitaryPersonnelRequest $request)
    {
        $data = $request->validated();
        $data['created_by'] = auth()->id();

        $personnel = MilitaryPersonnel::create($data);

        return redirect()
            ->route('personnel.show', $personnel)
            ->with('success', 'Военнослужащий успешно добавлен');
    }

    /**
     * Display the specified resource.
     */
    public function show(MilitaryPersonnel $personnel)
    {
        $personnel->load(['assessments.psychologicalTest', 'creator']);

        return view('military-personnel.show', compact('personnel'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(MilitaryPersonnel $personnel)
    {
        $ranks = $this->getRanks();
        return view('military-personnel.edit', compact('personnel', 'ranks'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateMilitaryPersonnelRequest $request, MilitaryPersonnel $personnel)
    {
        $personnel->update($request->validated());

        return redirect()
            ->route('personnel.show', $personnel)
            ->with('success', 'Данные военнослужащего обновлены');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(MilitaryPersonnel $personnel)
    {
        $personnel->delete();

        return redirect()
            ->route('personnel.index')
            ->with('success', 'Военнослужащий удален');
    }

    /**
     * Получить список воинских званий
     */
    private function getRanks(): array
    {
        return [
            'Рядовой',
            'Ефрейтор',
            'Младший сержант',
            'Сержант',
            'Старший сержант',
            'Старшина',
            'Прапорщик',
            'Старший прапорщик',
            'Младший лейтенант',
            'Лейтенант',
            'Старший лейтенант',
            'Капитан',
            'Майор',
            'Подполковник',
            'Полковник',
            'Генерал-майор',
            'Генерал-лейтенант',
            'Генерал-полковник',
        ];
    }
}
