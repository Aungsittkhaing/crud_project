<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // $users = DB::table('users')->get();
        // $users = DB::table('users')->select('name', 'email')->get();
        // $users = DB::table('users')->pluck('name', 'email');

        // $users = DB::table('users')
        //     ->where('id', '>', 5)
        //     ->orderBy('name', 'desc')
        //     ->get();

        // $users = User::all();
        // $sumUsers = round($users->sum('age'));
        // return $sumUsers;

        // $data = [1, 2, 3, 4, 5, 6, 7];
        // $collection = collect($data)
        //     ->filter(function ($number) {
        //         return $number > 2;
        //     })
        //     ->map(function ($number) {
        //         return $number * 2;
        //     });
        // return $collection;

        // $data = [1, 2, 3, 4, 5, 6, 7];
        // $collection = collect($data);
        // $max = $collection->max();
        // return $max;

        // $data = [1, 2, 3, 4, 5, 6, 7];
        // $numbers = collect($data);
        // $total = $numbers->sum();
        // $percentage = $numbers->map(function ($number) use ($total) {
        //     return $number / $total * 100;
        // });
        // return $percentage;
        // $percentage->each(function ($percentage) {
        //     echo $percentage . "<br>";
        // });

        $searchName = "Eleonore Daugherty";
        $users = User::all();
        $searchUser = $users->search(function ($user) use ($searchName) {
            return $user->name == $searchName;
        });
        return $searchUser;

        // $searchUser->each(function ($user) {
        //     echo $user->name . "<br>";
        // });

        // $posts = $user->posts;
        // foreach ($posts as $post) {
        //     echo "post_id = " . $post->id;
        //     echo $post->title . "<br>";
        //     echo $post->user_id . "<br>";
        //     echo "<hr>";
        // }
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $posts = Post::all();
        return view('user.create', compact('posts'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // $user = new User();
        // $user->name = $request->name;
        // $user->save();

        // $user->posts()->attach($request->post_ids);
        // return redirect()->back();

        DB::table('users')->insert([
            'name' => $request->name,
            'email' => 'admin123@gmail.com'
        ]);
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
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
