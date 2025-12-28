<?php

namespace App\Http\Controllers;

use App\Models\Member;
use Illuminate\Http\Request;

class MemberController extends Controller
{
    public function index(Request $request)
    {
        $query = Member::query();

        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('name', 'like', '%' . $request->search . '%')
                    ->orWhere('email', 'like', '%' . $request->search . '%');
            });
        }

        if ($request->filled('profession')) {
            $query->where('profession', 'like', '%' . $request->profession . '%');
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $members = $query->paginate(10)->withQueryString();

        return view('members.index', compact('members'));
    }

    public function create()
    {
        return view('members.create');
    }
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:members',
            'profession' => 'required',
            'company' => 'nullable',
            'linkedin_url' => 'nullable|url',
            'status' => 'required|in:active,inactive'
        ]);

        Member::create($request->all());

        return redirect()->route('members.index');
    }
    public function edit($id)
    {
        $member = Member::findOrFail($id);
        return view('members.edit', compact('member'));
    }
    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:members,email,' . $id,
            'profession' => 'required',
            'company' => 'nullable',
            'linkedin_url' => 'nullable|url',
            'status' => 'required|in:active,inactive'
        ]);

        $member = Member::findOrFail($id);
        $member->update($request->all());

        return redirect()->route('members.index');
    }
    public function destroy($id)
    {
        $member = Member::findOrFail($id);
        $member->delete();

        return redirect()->route('members.index');
    }

    public function export()
    {
        $members = Member::all();

        return response()->streamDownload(function () use ($members) {
            $handle = fopen('php://output', 'w');

            fputcsv($handle, ['Name', 'Email', 'Profession', 'Company', 'Status']);

            foreach ($members as $member) {
                fputcsv($handle, [
                    $member->name,
                    $member->email,
                    $member->profession,
                    $member->company,
                    $member->status
                ]);
            }

            fclose($handle);
        }, 'members.csv');
    }
    public function show($id)
    {
        $member = Member::with('successStories')->findOrFail($id);
        return view('members.show', compact('member'));
    }


}
