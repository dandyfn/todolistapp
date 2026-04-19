<?php

namespace App\Http\Controllers\Todo;

use App\Http\Controllers\Controller;
use App\Models\Todo;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class Todocontroller extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        $max_data = 2;

        if (request('search')) {
           $data = Todo::where('task','like','%'.request('search').'%')->where('user_id',Auth::user()->id)
           ->orderBy('task','asc')->paginate($max_data)->withQueryString();
        } else {
            $data = Todo::orderBy('task','asc')->where('user_id',Auth::user()->id)->paginate($max_data);
        
        }
        return view('todo.app',['data'=>$data]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
        $request->validate([
            'task'=>'required|min:3|max:25'
        ],[
            'task.min' => 'minimal isian adalah 3 karakter',
            'task.required' => 'task wajib diisi!',
            'task.max' => 'maksimal isian adalah 25 karakter',
        ]);

        $data = [
            'task' => $request->input('task'),
            'user_id' => Auth::user()->id
        ];

        Todo::create($data);
        return redirect()->route('todo')->with('success','berhasil menambakan data');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //

             $request->validate([
            'task'=>'required|min:3|max:25'
        ],[
            'task.min' => 'minimal isian adalah 3 karakter',
            'task.required' => 'task wajib diisi!',
            'task.max' => 'maksimal isian adalah 25 karakter',
        ]);

        $data = [
            'task' => $request->input('task'),
            'is_done' => $request->input('is_done')
        ];

        Todo::where('id',$id)->where('user_id',Auth::user()->id)->update($data);
        return redirect()->route('todo')->with('success','berhasil mengubah data');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
         Todo::where('id',$id)->where('user_id',Auth::user()->id)->delete();
         return redirect()->route('todo')->with('success','berhasil menghapus data');
    }
}
