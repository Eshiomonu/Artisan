<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SkillAssessment;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Redirect;
use LiteSpeed\Str;

class SkillAssessmentController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(): View
    {
         $skillAssessment = SkillAssessment::orderBy("id", "DESC")->get(["title", "identity", "skill_type"]);
        return view("admin.skill_assessment.skill-assessment", compact('skillAssessment'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create(): View
    {
        return view("admin.skill_assessment.add-skillAssessment");
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request): RedirectResponse
    {
         $request->validate([
             "title" => "required",
         ]);
         $content = [
             "title" => $request->post("title"),
             "skill_type" => $request->post("skill_type"),
             "identity" => \Illuminate\Support\Str::random(50)
         ];
         SkillAssessment::create($content);
         return Redirect::to("admin/secure/skill/assessment")->with("response", "Skill Assessment Created...");
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id): View
    {
        $skillAssessment = SkillAssessment::where("identity", $id)->firstorFail();
        return view("admin.skill_assessment.edit-skill-assessment", compact('skillAssessment'));

    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id): RedirectResponse
    {
        $skillAssessment = SkillAssessment::where("identity", $id)->update(["title" => $request->post("title")]);
        return Redirect::to("admin/secure/skill/assessment")->with("response", "Skill Assessment Created...");


    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
    }
}
