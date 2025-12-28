<?php

namespace App\Http\Controllers;

use App\Models\Member;
use App\Models\SuccessStory;
use Illuminate\Http\Request;

class SuccessStoryController extends Controller
{
    public function create(Member $member)
    {
        return view('success_stories.create', compact('member'));
    }

    public function store(Request $request, Member $member)
    {
        $request->validate([
            'title' => 'required',
            'story' => 'required',
        ]);

        $member->successStories()->create($request->all());

        return redirect()->route('members.show', $member->id);
    }

    public function destroy(SuccessStory $successStory)
    {
        $memberId = $successStory->member_id;
        $successStory->delete();

        return redirect()->route('members.show', $memberId);
    }
}
