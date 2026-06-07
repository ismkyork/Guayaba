<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ProjectMatch;
use Illuminate\Support\Facades\DB;
use App\Models\Project;

class ProjectMatchController extends Controller
{
    //El cliente acepta la propuesta del squad
    public function accept(Request $request, ProjectMatch $match){
        //Relación del proyecto
        $match->loadMissing('project.client', 'squad.leader');

        $userClientId = $request->user()->clientProfile->id ?? null;

        if ($match->project->client_id !== $userClientId){
            abort(403, __('messages.match.errors.unauthorized'));
        }

        if ($match->status !== 'pending'){
            return redirect()->back()->with('error', __('messages.match.errors.already_processed'));
        }

        DB::beginTransaction();

        try {
            $match->update([
                'status' => 'accepted_by_client'
            ]);

            //Notificación de que aceptaron el match
            $squadLeader = $match->squad->leader;
            if ($squadLeader) {
                $squadLeader->notify(new \App\Notifications\MatchAcceptedNotification($match->project));
            }

            DB::commit(); //Si todo sale bien se guardan los cambios
            return redirect()->back()->with('success', __('messages.match.success.accepted'));
        } catch (\Exception $e){
            DB::rollBack(); //Si hay un error se deshace todo

            report($e); //Se registra el rror 
            return redirect()->back()->with('error', __('messages.match.errors.internal_error'));
        }
    }

    // El cliente rechaza la propuesta de un squad
    public function reject(Request $request, ProjectMatch $match){
        $match->loadMissing('project.client', 'squad.leader');

        $userClientId = $request->user()->clientProfile->id ?? null;

        if ($match->project->client_id !== $userClientId) {
            abort(403, __('messages.match.errors.unauthorized'));
        }

        if ($match->status !== 'pending') {
            return redirect()->back()->with('error', __('messages.match.errors.already_processed'));
        }

        DB::beginTransaction();
        try {
            $match->update([
                'status' => 'rejected'
            ]);

            //Notificación de que rechazaron el match
            $squadLeader = $match->squad->leader;
            if ($squadLeader) {
                $squadLeader->notify(new \App\Notifications\MatchRejectedNotification($match->project));
            }

            DB::commit();
            return redirect()->back()->with('success', __('messages.match.success.rejected'));


        } catch (\Exception $e) {
            DB::rollBack();
            report($e);
            return redirect()->back()->with('error', __('messages.match.errors.internal_error'));
        }
    }
    public function apply(Request $request, Project $project){

        $squad = $request->user()->ledSquads;

        if (!$squad){
            abort(403, __('messages.match.errors.not_a_leader'));
        }

        $alreadyApplied = ProjectMatch::where('squad_id', $squad->id)
         ->where('project_id', $project->id)
         ->exists();

        if ($alreadyApplied){
            return redirect()->back()->with('error', __('messages.match.errors.already_applied'));
        }

        DB::beginTransaction();

        try{
            ProjectMatch::create([
                'squad_id' => $squad->id,
                'project_id' => $project->id,
                'is_interested' => 1,
                'status' => 'pending'
            ]);


            $clientUser = $project->client?->user;
            if ($clientUser) {
                $clientUser->notify(new \App\Notifications\ProjectApplicationNotification($project, $squad));
            }
            DB::commit();
            return redirect()->back()->with('success', __('messages.match.success.applied'));
        } catch (\Exception $e){
            DB::rollBack();
            report($e);
            return redirect()->back()->with('error', __('messages.match.errors.internal_error'));
        }

    }
}
