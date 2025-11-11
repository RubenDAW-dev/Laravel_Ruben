<?php

namespace App\Http\Controllers;

use App\Models\Address;
use App\Models\Event;
use App\Models\EventType;
use App\Models\User;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class EventController
{
    public function index(){
        $events = Event::all();
        return response()->json(['message' => null, 'data' => $events], 200);
    }
    public function show($id)
    {
        $event=Event :: findOrFail($id);
        if (!$event){
            return response()->json(['message' => 'Event not found'], 404);
        }
        return response()->json(['message' => null, 'data' => $event], 200);

    }
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'event_name' => 'required|string',
            'event_detail' => 'required|string|max:255',
            'event_type_id' => 'required|integer',
        ]);

        if ($validator->fails()) {
            return response()->json($validator->messages(), 400);
        }
        try {
            $type = EventType::findOrFail($request->get('event_type_id'));

            $event = Event::create([
                'event_name'    => $request->get('event_name'),
                'event_detail'  => $request->get('event_detail'),
                'event_type_id' => $type->id,
            ]);

            return response()->json(["message" => 'Event Created', 'data' => $event], 200);

        } catch (ModelNotFoundException) {
            return response()->json(["message" => "No existe ese tipo de evento"], 404);
        } catch (\Exception $e) {
            return response()->json(["message" => "Error al crear el evento", "error"   => $e->getMessage()], 500);
        }

    }


    public function listUsers(Event $event)
    {
        $users = $event->users;
        return response()->json(['message' => null, 'data' => $users], 200);
    }


}
