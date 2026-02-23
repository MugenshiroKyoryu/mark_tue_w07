<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ExpertPerson;
use App\Models\Communities;

class ExpertPersonController extends Controller
{
    public function index()
    {
        $experts = ExpertPerson::all();
        return view('expert_person.index', compact('experts'));
    }

    public function create()
    {
        $communities = Communities::all();
        return view('expert_person.create', compact('communities'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'fname'        => 'required',
            'lname'        => 'required',
            'community_id' => 'required',
        ]);

        ExpertPerson::create($request->post());

        return redirect()
            ->route('expert_person.index')
            ->with('success', 'Expert person has been added');
    }

    public function edit(ExpertPerson $expert_person)
    {
        $communities = Communities::all();
        return view('expert_person.edit', compact('expert_person', 'communities'));
    }

    public function update(Request $request, ExpertPerson $expert_person)
    {
        $request->validate([
            'fname'        => 'required',
            'lname'        => 'required',
            'community_id' => 'required',
        ]);

        $expert_person->fill($request->post())->save();

        return redirect()
            ->route('expert_person.index')
            ->with('success', 'Expert person has been updated');
    }

    public function destroy(ExpertPerson $expert_person)
    {
        $expert_person->delete();

        return redirect()
            ->route('expert_person.index')
            ->with('success', 'Expert person has been deleted');
    }

    public function show(ExpertPerson $expert_person)
    {
        return view('expert_person.show', compact('expert_person'));
    }
}
